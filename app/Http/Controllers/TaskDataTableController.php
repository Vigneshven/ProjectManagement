<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class TaskDataTableController extends Controller
{
    //

    public function index(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:100',
            'status' => 'nullable|in:pending,in_progress,completed',
            'created_at' => 'nullable|date',
        ]);

        $query = $project->tasks()->withCount('comments');


        if (isset($validated['title'])) {
            $query->where('title', 'like', '%' . $validated['title'] . '%');
        }

        if (isset($validated['description'])) {
            $query->where('description', 'like', '%' . $validated['description'] . '%');
        }

        if (isset($validated['status'])) {
            $query->where('status', $validated['status']);
        }
        if (isset($validated['created_at'])) {
            $query->whereDate('created_at', $validated['created_at']);
        }

        return DataTables::eloquent($query)->editColumn('status', function ($project) {
            return match ($project->status) {
                'pending' => 'Pending',
                'in_progress' => 'In-Progress',
                'completed' => 'Completed',
                default => $project->status,
            };
        })->editColumn('created_at', function ($task) {
            return $task->created_at->format('d-m-Y h:i A');
        })->editColumn('budget', function ($task) {
            return number_format($task->budget ?? 0, 2);
        })->addColumn('actions', function ($task) {
            return '
            <button
              type="button"
              class="edit-task-btn"
              data-task-id="' . $task->id . '"
              data-title="' . e($task->title) . '"
              data-description="' . e($task->description) . '"
              data-status="' . e($task->status) . '"
              data-budget="' . e($task->budget) . '"
            >
                Edit
            </button>
            <button
               type="button"
               class="delete-task-btn"
               data-task-id="' . $task->id . '"
               data-task-title="' . e($task->title) . '"
            >
               Delete
            </button>
            <button type="button" class="task-details-btn" data-task-id="' . $task->id . '">
                  Comments ' . $task->comments_count . '
            </button>
            '
            ;
        })->rawColumns(['actions'])->toJson();
    }
}
