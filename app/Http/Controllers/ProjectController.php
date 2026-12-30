<?php

namespace App\Http\Controllers;

use App\Contracts\ProjectExporter;
use App\Events\ProjectCreated;
use App\Http\Requests\CreateProjectBulkTaskRequest;
use App\Http\Requests\CreateProjectRequest;
use App\Http\Requests\CreateProjectTaskRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Http\Requests\UpdateProjectTaskRequest;
use App\Jobs\GenerateProjectReport;
use App\Mail\ProjectCreateMail;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function export(ProjectExporter $projectExporter)
    {
        return $projectExporter->export(auth()->user());
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $query = auth()->user()->role === "admin" ? Project::query() : auth()->user()->projects();

        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        if ($request->filter === 'has_tasks') {
            $query->has('tasks');
        }

        if ($request->filter === 'has_pending_tasks') {
            $query->whereHas('tasks', function ($query) {
                $query->where('status', 'pending');
            });
        }

        $projects = $query->get();

        return view('projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $users = auth()->user()->role === 'admin' ?
            User::where('role', '!=', 'admin')->get()
            : collect();

        $githubRepositories = $this->getGithubRepositories();

        return view('projects.create', compact('users', 'githubRepositories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateProjectRequest $request)
    {
        //

        $validated = $request->validated();

        $documentPath = null;

        if ($request->hasFile('document')) {
            $documentPath = $request->file('document')->store('project-documents', 'public');
        }

        $validated['document'] = $documentPath;

        $project = Project::create(collect($validated)->except('users')->toArray());

        if (auth()->user()->role === 'admin') {
            $project->users()->sync($validated['users'] ?? []);
        } else {
            $project->users()->attach(auth()->id());
        }

        if (auth()->user()->role !== 'admin') {
            event(new ProjectCreated($project, auth()->user()));
        }

        $adminEmail = User::where('role', 'admin')->pluck('email')->toArray();

        if (!empty($adminEmail)) {
            Mail::to($adminEmail)->queue((new ProjectCreateMail($project, auth()->user()))
                ->onQueue('emails'));
        }

        /*
        send mail after specific delay
        if (!empty($adminEmail)) {
            Mail::to($adminEmail)->later(now()->addSeconds(20), new ProjectCreateMail($project, auth()->user()));
        }

        */

        return redirect()->route('projects.index')->with('success', 'Project Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        //

        $project->load([
            'tasks' => function ($query) {
                $query->where('status', 'pending')->withCount([
                    'comments',
                    'comments as recent_comments_count' => function ($query) {
                        $query->where('created_at', '>=', now()->subDays(7));
                    }
                ])->with([
                            'comments' => function ($query) {
                                $query->where('created_at', '>=', now()->subDays(7))->latest()->take(2);
                            }
                        ]);
            }
        ]);
        return view('projects.show', compact('project'));
    }

    public function storeTask(CreateProjectTaskRequest $request, Project $project)
    {
        $validated = $request->validated();

        $project->tasks()->create($validated);

        return redirect()->route('projects.show', $project)
            ->with('success', 'Task created successfully!');
    }

    public function storeBulkTasks(CreateProjectBulkTaskRequest $request, Project $project)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($project, $validated) {
            $project->tasks()->createMany($validated['tasks']);
        });

        return redirect()->route('projects.show', $project)
            ->with('success', 'Task created successfully!');
    }
    /**
     * Show the form for editing the specified task.
     */
    public function editTask(Project $project, $task)
    {
        $task = $project->tasks()->findOrFail($task);

        return response()->json($task);
    }

    public function updateTask(UpdateProjectTaskRequest $request, Project $project, $task)
    {
        $task = $project->tasks()->findOrFail($task);

        $validated = $request->validated();

        $task->update($validated);

        return redirect()->route('projects.show', $project)->with('success', 'Task updated successfully');
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        $users = auth()->user()->role === 'admin'
            ? User::where('role', '!=', 'admin')->get()
            : collect();

        $selectedUsers = $project->users->pluck('id')->toArray();

        $githubRepositories = $this->getGithubRepositories();

        return view('projects.edit', compact('project', 'users', 'selectedUsers', 'githubRepositories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProjectRequest $request, Project $project)
    {
        //
        $validated = $request->validated();

        // $project->update($validated);

        $oldDocument = $project->document;
        $newDocument = null;

        if ($request->hasFile('document')) {
            $newDocument = $request->file('document')
                ->store('project-documents', 'public');

            $validated['document'] = $newDocument;
        } else {
            unset($validated['document']);
        }

        $project->update(
            collect($validated)->except('users')->toArray()
        );

        if ($newDocument && $oldDocument) {
            Storage::disk('public')->delete($oldDocument);
        }

        $project->update(collect($validated)->except('users')->toArray());

        if (auth()->user()->role === 'admin') {
            $project->users()->sync($validated['users'] ?? []);
        }

        return redirect()->route('projects.index')->with('success', 'Project Updated Successfully');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        //


        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project Deleted Successfully');
    }

    /**
     * Soft delete projects
     */

    public function trash()
    {
        $query = auth()->user()->role === 'admin' ?
            Project::onlyTrashed()
            : auth()->user()->projects()->onlyTrashed();

        $projects = $query->get();

        return view('projects.trash', compact('projects'));
    }

    /**
     * Restore soft delete projects
     */

    public function restore($id)
    {
        $project = Project::onlyTrashed()->findOrFail($id);

        if (
            auth()->user()->role !== 'admin' &&
            !$project->users()->where('users.id', auth()->id())->exists()
        ) {
            abort(403);
        }

        $project->restore();

        return redirect()->route('projects.trash')
            ->with('success', 'Project Created Successfully');
    }

    /**
     * Delete Project Permanently
     */

    public function forceDelete($id)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $project = Project::onlyTrashed()->findOrFail($id);

        $project->forceDelete();

        return redirect()->route('projects.trash')
            ->with('success', 'Project permanently deleted');
    }
    /**
     * Remove the specified resource(task) from storage.
     */

    public function destroyTask(Project $project, $task)
    {
        $task = $project->tasks()->findOrFail($task);

        $task->delete();

        return redirect()->route('projects.show', $project)->with('success', 'Task deleted successfully');
    }

    // project report generate queue
    public function generateReport(Project $project)
    {

        Bus::batch([
            (new GenerateProjectReport($project)),
        ])->name("Generated report for {$project->name}")
            ->onQueue('reports')
            ->dispatch();


        return redirect()
            ->back()
            ->with('success', 'Project report generation has been queued successfully');
    }

    // get git repos

    private function getGithubRepositories(): array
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

}
