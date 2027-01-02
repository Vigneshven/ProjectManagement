<?php

namespace App\Http\Controllers;

use App\Events\TaskCommentAdded;
use App\Models\Project;
use App\Models\Task;
use App\Services\GitHubService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    //
    public function show(Project $project, Task $task, GitHubService $githubService)
    {
        $task = $project->tasks()->with('comments.user')->findOrFail($task->id);

        $commits = [];

        if ($task->github_branch && $project->github_repo) {
            $commits = $githubService->getBranchCommits(
                $project->github_repo,
                $task->github_branch
            );
        }

        return response()->json([
            'data' => [
                'id' => $task->id,
                'title' => $task->title,
                'description' => $task->description,
                'status' => $task->status,
                'created_at' => $task->created_at->format('d-m-Y h:i A'),
                'github_branch' => $task->github_branch,
                'commits' => $commits,
                'comments' => $task->comments->map(function ($comment) {
                    return [
                        'id' => $comment->id,
                        'user_id' => $comment->user_id,
                        'comment' => $comment->comment,
                        'user_name' => $comment->user?->name ?? 'Unknown',
                        'created_at' => $comment->created_at->format('d-m-Y h:i A'),
                    ];
                })
            ]

        ]);
    }

    public function storeComment(Request $request, Project $project, Task $task)
    {
        $validated = $request->validate([
            'comment' => ['required', 'string', 'max:2000']
        ]);

        $task = $project->tasks()->findOrFail($task->id);

        $comment = $task->comments()->create([
            'comment' => $validated['comment'],
            'user_id' => auth()->id(),
        ]);

        $comment->load('user');

        $commentDate = [
            'id' => $comment->id,
            'user_id' => $comment->user_id,
            'comment' => $comment->comment,
            'user_name' => $comment->user?->name ?? 'Unknown',
            'created_at' => $comment->created_at->format('d-m-Y h:i A'),
        ];

        broadcast(new TaskCommentAdded($task->id, $commentDate))->toOthers();

        return response()->json([
            'message' => 'Comment added successfully',
            'data' => $commentDate,
        ], 201);
    }


    public function createGithubBranch(
        Request $request,
        Project $project,
        Task $task,
        GitHubService $githubService
    ) {
        $validated = $request->validate([
            'branch_name' => [
                'required',
                'string',
                'max:100',
                'regex:/^[A-Za-z0-9._\/-]+$/',
            ],
            'base_branch' => ['required', 'string', 'max:100'],
        ]);

        // Verify that the task belongs to this project.
        $task = $project->tasks()->findOrFail($task->id);

        if (!$project->github_repo) {
            return response()->json([
                'message' => 'No GitHub repository is linked to this project.',
            ], 422);
        }

        if ($task->github_branch) {
            return response()->json([
                'message' => 'A GitHub branch is already linked to this task.',
            ], 409);
        }

        $result = $githubService->createBranch(
            $project->github_repo,
            $validated['branch_name'],
            $validated['base_branch']
        );

        if (!$result['success']) {
            return response()->json([
                'message' => $result['message'],
            ], 422);
        }

        $task->update([
            'github_branch' => $result['branch'],
        ]);

        return response()->json([
            'message' => 'GitHub branch created and linked successfully.',
            'data' => [
                'branch' => $task->github_branch,
            ],
        ], 201);
    }

    public function getGithubBranches(
        Project $project,
        GitHubService $githubService
    ) {
        if (!$project->github_repo) {
            return response()->json([
                'message' => 'No GitHub repository linked to this project.',
            ], 422);
        }

        $branches = $githubService->getBranches($project->github_repo);

        return response()->json([
            'branches' => $branches,
        ]);
    }

    public function linkGithubBranch(
        Request $request,
        Project $project,
        Task $task,
        GitHubService $githubService
    ) {
        $validated = $request->validate([
            'branch_name' => ['required', 'string', 'max:100'],
        ]);

        $task = $project->tasks()->findOrFail($task->id);

        if (!$project->github_repo) {
            return response()->json([
                'message' => 'No GitHub repository linked to this project.',
            ], 422);
        }

        if ($task->github_branch) {
            return response()->json([
                'message' => 'A branch is already linked to this task.',
            ], 422);
        }

        $exists = $githubService->branchExists(
            $project->github_repo,
            $validated['branch_name']
        );

        if ($exists !== true) {
            return response()->json([
                'message' => 'Unable to verify the selected GitHub branch.',
            ], 422);
        }

        $task->update([
            'github_branch' => $validated['branch_name'],
        ]);

        return response()->json([
            'success' => true,
            'branch' => $task->github_branch,
            'message' => 'Existing GitHub branch linked successfully.',
        ]);
    }

    public function unlinkGithubBranch(
        Project $project,
        Task $task
    ) {
        $task = $project->tasks()->findOrFail($task->id);

        if (!$task->github_branch) {
            return response()->json([
                'message' => 'No GitHub branch is linked to this task.',
            ], 422);
        }

        $task->update([
            'github_branch' => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'GitHub branch unlinked successfully.',
        ]);
    }
}
