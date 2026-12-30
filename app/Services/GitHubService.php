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
}