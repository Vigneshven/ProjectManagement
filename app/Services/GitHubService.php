<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GitHubService
{
    public function getRepositories(): array
    {
        $repositories = [];
        $page = 1;

        try {
            do {
                $response = Http::timeout(5)->get(
                    'https://api.github.com/users/Vigneshven/repos',
                    [
                        'per_page' => 100,
                        'page' => $page,
                        'type' => 'owner',
                        'sort' => 'updated',
                    ]
                );

                if ($response->failed()) {
                    return [];
                }

                $data = $response->json();

                $repositories = array_merge(
                    $repositories,
                    collect($data)->map(fn($repo) => [
                        'name' => $repo['full_name'],
                        'url' => $repo['html_url'],
                    ])->toArray()
                );

                $page++;

            } while (count($data) === 100);
        } catch (ConnectionException $e) {
            return [];
        }

        return $repositories;
    }

    public function getLatestCommit(string $repositoryUrl): string
    {
        $path = parse_url($repositoryUrl, PHP_URL_PATH);
        $parts = explode('/', trim($path, '/'));

        if (count($parts) !== 2) {
            return 'Invalid repository';
        }

        [$owner, $repo] = $parts;

        return Cache::remember(
            "github_commit_{$owner}_{$repo}",
            now()->addMinutes(5),
            function () use ($owner, $repo) {
                try {
                    $response = Http::timeout(10)
                        ->accept('application/vnd.github+json')
                        ->withHeaders(['User-Agent' => 'ProjectManagement'])
                        ->get(
                            "https://api.github.com/repos/{$owner}/{$repo}/commits",
                            ['per_page' => 1]
                        );

                    if ($response->successful()) {
                        $commit = $response->json()[0] ?? null;

                        return $commit
                            ? $commit['commit']['message']
                            : 'No commits yet';
                    }

                    Log::error('GitHub API failed', [
                        'status' => $response->status(),
                        'repository' => "{$owner}/{$repo}",
                    ]);
                } catch (ConnectionException $e) {
                    Log::error('GitHub connection failed', [
                        'repository' => "{$owner}/{$repo}",
                        'message' => $e->getMessage(),
                    ]);
                }

                return 'Unable to fetch commit';
            }
        );
    }


    public function createBranch(
        string $repositoryUrl,
        string $branchName,
        string $baseBranch = 'main'
    ): array {
        $path = parse_url($repositoryUrl, PHP_URL_PATH);
        $parts = explode('/', trim($path, '/'));

        if (count($parts) !== 2) {
            return [
                'success' => false,
                'message' => 'Invalid repository URL',
            ];
        }

        [$owner, $repo] = $parts;

        $token = config('services.github.token');

        if (!$token) {
            return [
                'success' => false,
                'message' => 'GitHub token is not configured',
            ];
        }

        try {
            $client = Http::timeout(10)
                ->withToken($token)
                ->accept('application/vnd.github+json')
                ->withHeaders(['User-Agent' => 'ProjectManagement']);

            $baseResponse = $client->get(
                "https://api.github.com/repos/{$owner}/{$repo}/git/ref/heads/" . rawurlencode($baseBranch)
            );

            if ($baseResponse->failed()) {
                return [
                    'success' => false,
                    'message' => 'Unable to find the base branch',
                ];
            }

            $sha = $baseResponse->json('object.sha');

            $response = $client->post(
                "https://api.github.com/repos/{$owner}/{$repo}/git/refs",
                [
                    'ref' => "refs/heads/{$branchName}",
                    'sha' => $sha,
                ]
            );

            if ($response->successful()) {
                return [
                    'success' => true,
                    'message' => 'Branch created successfully',
                    'branch' => $branchName,
                ];
            }

            Log::error('GitHub branch creation failed', [
                'repository' => "{$owner}/{$repo}",
                'branch' => $branchName,
                'status' => $response->status(),
                'response' => $response->json(),
            ]);

            return [
                'success' => false,
                'message' => $response->json('message', 'Unable to create branch'),
            ];

        } catch (ConnectionException $e) {
            Log::error('GitHub branch creation connection failed', [
                'message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => 'Unable to connect to GitHub',
            ];
        }
    }


    public function getBranchCommits(
        string $repositoryUrl,
        string $branchName
    ): array {
        $path = parse_url($repositoryUrl, PHP_URL_PATH);
        $parts = explode('/', trim($path, '/'));

        if (count($parts) !== 2) {
            return [];
        }

        [$owner, $repo] = $parts;

        $cacheKey = "github_commits_{$owner}_{$repo}_" . md5($branchName);

        return Cache::remember(
            $cacheKey,
            now()->addMinutes(2),
            function () use ($owner, $repo, $branchName) {
                try {
                    $response = Http::timeout(10)
                        ->accept('application/vnd.github+json')
                        ->withHeaders(['User-Agent' => 'ProjectManagement'])
                        ->get(
                            "https://api.github.com/repos/{$owner}/{$repo}/commits",
                            [
                                'sha' => $branchName,
                                'per_page' => 10,
                            ]
                        );

                    if ($response->successful()) {
                        return collect($response->json())->map(function ($commit) {
                            return [
                                'sha' => substr($commit['sha'], 0, 7),
                                'message' => $commit['commit']['message'],
                                'author' => $commit['commit']['author']['name'] ?? 'Unknown',
                                'date' => $commit['commit']['author']['date'] ?? null,
                                'url' => $commit['html_url'],
                            ];
                        })->toArray();
                    }

                    Log::error('GitHub branch commits request failed', [
                        'repository' => "{$owner}/{$repo}",
                        'branch' => $branchName,
                        'status' => $response->status(),
                    ]);

                } catch (ConnectionException $e) {
                    Log::error('GitHub branch commits connection failed', [
                        'message' => $e->getMessage(),
                    ]);
                }

                return [];
            }
        );
    }


    public function branchExists(
        string $repositoryUrl,
        string $branchName
    ): ?bool {
        $path = parse_url($repositoryUrl, PHP_URL_PATH);
        $parts = explode('/', trim($path, '/'));

        if (count($parts) !== 2) {
            return null;
        }

        [$owner, $repo] = $parts;

        $token = config('services.github.token');

        if (!$token) {
            return null;
        }

        try {
            $response = Http::timeout(10)
                ->withToken($token)
                ->accept('application/vnd.github+json')
                ->withHeaders(['User-Agent' => 'ProjectManagement'])
                ->get(
                    "https://api.github.com/repos/{$owner}/{$repo}/git/ref/heads/" .
                    implode('/', array_map('rawurlencode', explode('/', $branchName)))
                );

            if ($response->successful()) {
                return true;
            }

            if ($response->status() === 404) {
                return false;
            }

            Log::warning('GitHub branch check failed', [
                'repository' => "{$owner}/{$repo}",
                'branch' => $branchName,
                'status' => $response->status(),
            ]);

        } catch (ConnectionException $e) {
            Log::error('GitHub branch check connection failed', [
                'message' => $e->getMessage(),
            ]);
        }

        return null;
    }


}