<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProjectDataTableController extends Controller
{
    //
    public function index(Request $request)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:100',
            'status' => 'nullable|in:pending,in_progress,completed',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'filter' => 'nullable|in:has_tasks,has_no_tasks,has_pending_tasks,has_no_pending_tasks',
        ]);
        $query = Project::query();

        $query->withCount([
            'tasks',
            'tasks as pending_tasks_count' => function ($query) {
                $query->where('status', 'pending');
            }
        ]);

        if (isset($validated['name'])) {
            $query->where('name', 'like', '%' . $validated['name'] . '%');
        }

        if (isset($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        if (isset($validated['start_date'])) {
            $query->whereDate('start_date', $validated['start_date']);
        }

        if (isset($validated['end_date'])) {
            $query->whereDate('end_date', $validated['end_date']);
        }

        if (isset($validated['filter'])) {
            if ($validated['filter'] === 'has_tasks') {
                $query->has('tasks');
            }
            if ($validated['filter'] === 'has_no_tasks') {
                $query->doesntHave('tasks');
            }
            if ($validated['filter'] === 'has_pending_tasks') {
                $query->whereHas('tasks', function ($query) {
                    $query->where('status', 'pending');
                });
            }
            if ($validated['filter'] === 'has_no_pending_tasks') {
                $query->whereDoesntHave('tasks', function ($query) {
                    $query->where('status', 'pending');
                });
            }
        }

        return DataTables::eloquent($query)->editColumn('status', function ($project) {
            return match ($project->status) {
                'pending' => 'Pending',
                'in_progress' => 'In-Progress',
                'completed' => 'Completed',
                default => $project->status,
            };
        })->editColumn('budget', function ($project) {
            return number_format($project->budget ?? 0, 2);
        })->addColumn('tasks_count', function ($project) {
            return $project->tasks_count;
        })->addColumn('pending_tasks_count', function ($project) {
            return $project->pending_tasks_count;
        })->addColumn('actions', function ($project) {
            return '
        <div class="actions-btn">
            <a href="' . route('projects.show', $project->id) . '" class="btn-view">View</a>
            <a href="' . route('projects.edit', $project->id) . '" class="btn-edit">Edit</a>
            <form action="' . route('projects.destroy', $project->id) . '" method="POST" class="delete-form" onsubmit="return confirm(\'Are you sure you want to delete this project?\')">
                ' . csrf_field() . '
                ' . method_field('DELETE') . '
                <button type="submit" class="btn-delete">Delete</button>
            </form>
        </div>
    ';

        })->rawColumns(['actions'])->toJson();
    }
}
