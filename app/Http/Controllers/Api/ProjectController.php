<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    //
    public function index(Request $request)
    {
        $validated = $request->validate([
            'status' => 'sometimes|in:pending,in_progress,completed',
            'search' => 'sometimes|nullable|string|max:100',
            'sort_by' => 'sometimes|nullable|in:name,status,start_date,end_date,created_at',
            'sort_order' => 'sometimes|nullable|in:asc,desc',
            'start_date_from' => 'sometimes|nullable|date',
            'start_date_to' => 'sometimes|nullable|date|after_or_equal:start_date_from',
            'end_date_from' => 'sometimes|nullable|date',
            'end_date_to' => 'sometimes|nullable|date|after_or_equal:end_date_from',
        ]);
        $query = Project::query();
        if (isset($validated['status'])) {
            $query->where('status', $validated['status']);
        }
        if (isset($validated['search'])) {
            $query->where('name', 'like', '%' . $validated['search'] . '%');
        }

        if (isset($validated['start_date_from'])) {
            $query->where('start_date', '>=', $validated['start_date_from']);
        }

        if (isset($validated['start_date_to'])) {
            $query->where('start_date', '<=', $validated['start_date_to']);
        }

        if (isset($validated['end_date_from'])) {
            $query->where('end_date', '>=', $validated['end_date_from']);
        }

        if (isset($validated['end_date_to'])) {
            $query->where('end_date', '<=', $validated['end_date_to']);
        }

        $sortBy = $validated['sort_by'] ?? 'created_at';
        $sortOrder = $validated['sort_order'] ?? 'desc';

        $projects = $query->orderBy($sortBy, $sortOrder)->orderBy('id', 'asc')->paginate(5);

        return ProjectResource::collection($projects)->additional([
            'message' => 'Projects retrieved successfully'
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $project = Project::create($validated);

        return response()->json([
            'message' => 'Project created successfully',
            'data' => new ProjectResource($project),
        ], Response::HTTP_CREATED);
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',

        ]);

        $project->update($validated);

        return response()->json([
            'message' => 'Project updated successfully',
            'data' => new ProjectResource($project),
        ], Response::HTTP_OK);
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);
        $project->delete();

        return response()->json([
            'message' => 'project deleted successfully',
        ], Response::HTTP_OK);
    }
}
