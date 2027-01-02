<?php

namespace App\Http\Controllers;

use App\Events\GitHubPushReceived;
use App\Models\Task;
use Illuminate\Http\Request;

class GitHubWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $secret = config('services.github.webhook_secret');
        $signature = $request->header('X-Hub-Signature-256');

        if (!$secret) {
            return response()->json([
                'error' => 'Webhook secret is missing from Laravel configuration.',
            ], 401);
        }

        if (!$signature) {
            return response()->json([
                'error' => 'X-Hub-Signature-256 header is missing.',
            ], 401);
        }

        $expectedSignature = 'sha256=' . hash_hmac(
            'sha256',
            $request->getContent(),
            $secret
        );

        if (!hash_equals($expectedSignature, $signature)) {
            return response()->json([
                'error' => 'Webhook signature does not match.',
            ], 401);
        }

        $event = $request->header('X-GitHub-Event');

        if ($event !== 'push') {
            return response()->json([
                'message' => 'Event ignored.',
            ], 202);
        }

        $payload = $request->all();

        $repository = $payload['repository']['full_name'] ?? null;

        $branch = str_replace(
            'refs/heads/',
            '',
            $payload['ref'] ?? ''
        );

        $task = Task::where('github_branch', $branch)
            ->whereHas('project', function ($query) use ($repository) {
                $query->where(function ($query) use ($repository) {
                    $query->where('github_repo', $repository)
                        ->orWhere('github_repo', 'https://github.com/' . $repository);
                });
            })
            ->first();

        if (!$task) {
            return response()->json([
                'message' => 'No task is linked to this repository branch.',
            ], 200);
        }

        $commits = collect($payload['commits'] ?? [])
            ->map(function ($commit) use ($repository) {
                $sha = $commit['id'] ?? null;

                return [
                    'sha' => $sha,
                    'message' => $commit['message'] ?? null,
                    'author' => $commit['author']['name'] ?? 'Unknown',
                    'date' => $commit['timestamp'] ?? null,
                    'url' => $sha
                        ? "https://github.com/{$repository}/commit/{$sha}"
                        : null,
                ];
            })
            ->values()
            ->all();

        GitHubPushReceived::dispatch($task->id, $commits);

        return response()->json([
            'message' => 'Push event received.',
            'repository' => $repository,
            'branch' => $branch,
            'commits_count' => count($payload['commits'] ?? []),
            'task_id' => $task->id,
            'task_title' => $task->title,
        ]);
    }
}