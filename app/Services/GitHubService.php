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

        $cacheKey = "github_branch_commits_v3_{$owner}_{$repo}_" . md5($branchName);

        return Cache::remember(
            $cacheKey,
            now()->addMinutes(2),
            function () use ($owner, $repo, $branchName) {
                try {
                    $baseUrl = "https://api.github.com/repos/{$owner}/{$repo}";

                    // Resolve the selected branch to its latest commit SHA.
                    $encodedBranch = implode('/', array_map(
                        'rawurlencode',
                        explode('/', $branchName)
                    ));

                    $branchResponse = Http::timeout(10)
                        ->accept('application/vnd.github+json')
                        ->withToken(config('services.github.token'))
                        ->withHeaders([
                            'User-Agent' => 'ProjectManagement',
                        ])
                        ->get("{$baseUrl}/branches/{$encodedBranch}");

                    if (!$branchResponse->successful()) {
                        Log::error('GitHub branch lookup failed', [
                            'branch' => $branchName,
                            'status' => $branchResponse->status(),
                            'body' => $branchResponse->body(),
                        ]);

                        return [];
                    }

                    $branchSha = $branchResponse->json('commit.sha');

                    if (!$branchSha) {
                        return [];
                    }

                    // Compare main against the selected branch's HEAD SHA.
                    $response = Http::timeout(10)
                        ->accept('application/vnd.github+json')
                        ->withToken(config('services.github.token'))
                        ->withHeaders([
                            'User-Agent' => 'ProjectManagement',
                        ])
                        ->get("{$baseUrl}/compare/main...{$branchSha}");

                    if (!$response->successful()) {
                        Log::error('GitHub branch comparison failed', [
                            'branch' => $branchName,
                            'status' => $response->status(),
                            'body' => $response->body(),
                        ]);

                        return [];
                    }

                    return collect($response->json('commits', []))
                        ->map(function ($commit) {
                            return [
                                'sha' => substr($commit['sha'], 0, 7),
                                'message' => $commit['commit']['message'],
                                'author' => $commit['commit']['author']['name'] ?? 'Unknown',
                                'date' => $commit['commit']['author']['date'] ?? null,
                                'url' => $commit['html_url'],
                            ];
                        })
                        ->take(10)
                        ->values()
                        ->toArray();

                } catch (ConnectionException $e) {
                    Log::error('GitHub branch commits connection failed', [
                        'branch' => $branchName,
                        'message' => $e->getMessage(),
                    ]);

                    return [];
                }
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

    public function getBranches(string $repositoryUrl): array
    {
        try {
            $path = parse_url($repositoryUrl, PHP_URL_PATH);
            $repository = trim($path, '/');

            $response = Http::timeout(5)
                ->withToken(config('services.github.token'))
                ->get("https://api.github.com/repos/{$repository}/branches", [
                    'per_page' => 100,
                ]);

            if ($response->failed()) {
                Log::error('GitHub branches API failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return [];
            }

            return collect($response->json())
                ->pluck('name')
                ->toArray();

        } catch (ConnectionException $e) {
            Log::error('GitHub branches request failed: ' . $e->getMessage());

            return [];
        }
    }

    public function getPullRequest(
        string $repositoryUrl,
        string $branchName
    ): ?array {
        $path = parse_url($repositoryUrl, PHP_URL_PATH);
        $parts = explode('/', trim($path, '/'));

        if (count($parts) !== 2) {
            return null;
        }

        [$owner, $repo] = $parts;

        try {
            $response = Http::timeout(10)
                ->accept('application/vnd.github+json')
                ->withToken(config('services.github.token'))
                ->get(
                    "https://api.github.com/repos/{$owner}/{$repo}/pulls",
                    [
                        'head' => "{$owner}:{$branchName}",
                        'state' => 'all',
                        'per_page' => 100,
                    ]
                );

            if (!$response->successful()) {
                Log::error('GitHub pull request lookup failed', [
                    'branch' => $branchName,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return null;
            }

            $pullRequest = collect($response->json())
                ->sortByDesc('updated_at')
                ->first();

            if (!$pullRequest) {
                return null;
            }

            return [
                'number' => $pullRequest['number'],
                'title' => $pullRequest['title'],
                'state' => $pullRequest['state'],
                'merged' => !empty($pullRequest['merged_at']),
                'merge_commit_sha' => $pullRequest['merge_commit_sha'] ?? null,
                'url' => $pullRequest['html_url'],
            ];

        } catch (ConnectionException $e) {
            Log::error('GitHub pull request connection failed', [
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }

    public function getPullRequestCommits(
        string $repositoryUrl,
        string $branchName
    ): array {
        $pullRequest = $this->getPullRequest(
            $repositoryUrl,
            $branchName
        );

        if (!$pullRequest) {
            return [];
        }

        $path = parse_url($repositoryUrl, PHP_URL_PATH);
        [$owner, $repo] = explode('/', trim($path, '/'));

        $cacheKey = "github_pr_commits_v2_{$owner}_{$repo}_{$pullRequest['number']}";

        return Cache::remember(
            $cacheKey,
            now()->addMinutes(2),
            function () use ($owner, $repo, $pullRequest) {
                try {
                    $response = Http::timeout(10)
                        ->accept('application/vnd.github+json')
                        ->withToken(config('services.github.token'))
                        ->get(
                            "https://api.github.com/repos/{$owner}/{$repo}/pulls/{$pullRequest['number']}/commits",
                            ['per_page' => 100]
                        );

                    if (!$response->successful()) {
                        Log::error('GitHub PR commits request failed', [
                            'pull_request' => $pullRequest['number'],
                            'status' => $response->status(),
                        ]);

                        return [];
                    }

                    $commits = collect($response->json())
                        ->map(function ($commit) {
                            return [
                                'sha' => substr($commit['sha'], 0, 7),
                                'message' => $commit['commit']['message'],
                                'author' => $commit['commit']['author']['name'] ?? 'Unknown',
                                'date' => $commit['commit']['author']['date'] ?? null,
                                'url' => $commit['html_url'],
                            ];
                        });

                    // Add the merge commit when the PR has been merged.
                    if (
                        $pullRequest['merged'] &&
                        $pullRequest['merge_commit_sha']
                    ) {
                        $mergeResponse = Http::timeout(10)
                            ->accept('application/vnd.github+json')
                            ->withToken(config('services.github.token'))
                            ->get(
                                "https://api.github.com/repos/{$owner}/{$repo}/commits/{$pullRequest['merge_commit_sha']}"
                            );

                        if ($mergeResponse->successful()) {
                            $mergeCommit = $mergeResponse->json();

                            $mergeSha = substr($mergeCommit['sha'], 0, 7);

                            if (!$commits->contains('sha', $mergeSha)) {
                                $commits->push([
                                    'sha' => $mergeSha,
                                    'message' => $mergeCommit['commit']['message'],
                                    'author' => $mergeCommit['commit']['author']['name'] ?? 'Unknown',
                                    'date' => $mergeCommit['commit']['author']['date'] ?? null,
                                    'url' => $mergeCommit['html_url'],
                                ]);
                            }
                        }
                    }

                    return $commits->values()->toArray();

                } catch (ConnectionException $e) {
                    Log::error('GitHub PR commits connection failed', [
                        'message' => $e->getMessage(),
                    ]);

                    return [];
                }
            }
        );
    }
}