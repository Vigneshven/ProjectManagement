<?php

namespace App\Http\Controllers;

use App\Events\TaskCommentAdded;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    //
    public function show(Project $project, Task $task)
    {
        $task = $project->tasks()->with('comments.user')->findOrFail($task->id);

        return response()->json([
            'data' => [
                'id' => $task->id,
                'title' => $task->title,
                'description' => $task->description,
                'status' => $task->status,
                'created_at' => $task->created_at->format('d-m-Y h:i A'),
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
}
