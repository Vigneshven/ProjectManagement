<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Http;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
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
        $query = auth()->user()->role === "admin" ? Project::query() : auth()->user()->projects();

        $query->withExists('tasks');

        $query->withExists([
            'tasks as pending_tasks_exists' => function ($query) {
                $query->where('status', 'pending');
            }
        ]);

        $query->withExists([
            'tasks as completed_tasks_exists' => function ($query) {
                $query->where('status', 'completed');
            }
        ]);

        $query->withCount([
            'tasks',
            'tasks as pending_tasks_count' => function ($query) {
                $query->where('status', 'pending');
            },
            'tasks as completed_tasks_count' => function ($query) {
                $query->where('status', 'completed');
            }
        ]);

        $query->withSum('tasks', 'budget');

        $query->withSum([
            'tasks as pending_tasks_budget' => function ($query) {
                $query->where('status', 'pending');
            },
            'tasks as completed_tasks_budget' => function ($query) {
                $query->where('status', 'completed');
            },
        ], 'budget');

        $query->withAvg('tasks', 'budget')->withAvg([
            'tasks as pending_tasks_avg_budget' => function ($query) {
                $query->where('status', 'pending');
            },
            'tasks as completed_tasks_avg_budget' => function ($query) {
                $query->where('status', 'completed');
            },
        ], 'budget');

        $query->withMin('tasks', 'budget')->withMin([
            'tasks as pending_tasks_min_budget' => function ($query) {
                $query->where('status', 'pending');
            },
            'tasks as completed_tasks_min_budget' => function ($query) {
                $query->where('status', 'completed');
            },
        ], 'budget');

        $query->withMax('tasks', 'budget')->withMax([
            'tasks as pending_tasks_max_budget' => function ($query) {
                $query->where('status', 'pending');
            },
            'tasks as completed_tasks_max_budget' => function ($query) {
                $query->where('status', 'completed');
            },
        ], 'budget');

        if (isset($validated['name'])) {
            $query->where('name', 'like', '%' . $validated['name'] . '%');
        }

        if (isset($validated['status'])) {
            $query->byStatus($validated['status']);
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
            return Blade::render(
                '<x-project-status :status="$status"/>',
                ['status' => $project->status]
            );
        })->addColumn('github_commit', function ($project) {
            if (!$project->github_repo) {
                return 'Not linked';
            }
            $path = parse_url($project->github_repo, PHP_URL_PATH);
            $parts = explode('/', trim($path, '/'));

            if (count($parts) !== 2) {
                return 'Invalid repository';
            }

            [$owner, $repo] = $parts;

            $message = Cache::remember(
                "github_commit_{$owner}_{$repo}",
                now()->addMinutes(5),
                function () use ($owner, $repo) {
                    try {
                        $response = Http::timeout(10)
                            ->accept('application/vnd.github+json')
                            ->withHeaders([
                                'User-Agent' => 'ProjectManagement',
                            ])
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

                    } catch (ConnectionException $e) {
                        \Log::error('GitHub connection failed', [
                            'message' => $e->getMessage(),
                            'repository' => "{$owner}/{$repo}",
                        ]);
                    }

                    return 'Unable to fetch commit';
                }
            );

            return '<span class="github-commit-message" title="' . e($message) . '">'
                . e($message)
                . '</span>';
        })
            ->editColumn('budget', function ($project) {
                return number_format($project->budget ?? 0, 2);
            })->editColumn('start_date', function ($project) {
                return $project->start_date?->format('d-m-Y');
            })->editColumn('end_date', function ($project) {
                return $project->end_date?->format('d-m-Y');
            })->orderColumn('tasks_count', function ($query, $order) {
                $query->orderBy('tasks_count', $order);
            })->orderColumn('pending_tasks_count', function ($query, $order) {
                $query->orderBy('pending_tasks_count', $order);
            })->orderColumn('completed_tasks_count', function ($query, $order) {
                $query->orderBy('completed_tasks_count', $order);
            })->orderColumn('tasks_sum_budget', function ($query, $order) {
                $query->orderBy('tasks_sum_budget', $order);
            })->orderColumn('pending_tasks_budget', function ($query, $order) {
                $query->orderBy('pending_tasks_budget', $order);
            })->orderColumn('completed_tasks_budget', function ($query, $order) {
                $query->orderBy('completed_tasks_budget', $order);
            })->orderColumn('tasks_avg_budget', function ($query, $order) {
                $query->orderBy('tasks_avg_budget', $order);
            })->orderColumn('pending_tasks_avg_budget', function ($query, $order) {
                $query->orderBy('pending_tasks_avg_budget', $order);
            })->orderColumn('completed_tasks_avg_budget', function ($query, $order) {
                $query->orderBy('completed_tasks_avg_budget', $order);
            })->orderColumn('tasks_min_budget', function ($query, $order) {
                $query->orderBy('tasks_min_budget', $order);
            })->orderColumn('pending_tasks_min_budget', function ($query, $order) {
                $query->orderBy('pending_tasks_min_budget', $order);
            })->orderColumn('completed_tasks_min_budget', function ($query, $order) {
                $query->orderBy('completed_tasks_min_budget', $order);
            })->orderColumn('tasks_max_budget', function ($query, $order) {
                $query->orderBy('tasks_max_budget', $order);
            })->orderColumn('pending_tasks_max_budget', function ($query, $order) {
                $query->orderBy('pending_tasks_max_budget', $order);
            })->orderColumn('completed_tasks_max_budget', function ($query, $order) {
                $query->orderBy('completed_tasks_max_budget', $order);
            })->orderColumn('tasks_exists', function ($query, $order) {
                $query->orderBy('tasks_exists', $order);
            })->orderColumn('pending_tasks_exists', function ($query, $order) {
                $query->orderBy('pending_tasks_exists', $order);
            })->orderColumn('completed_tasks_exists', function ($query, $order) {
                $query->orderBy('completed_tasks_exists', $order);
            })->addColumn('tasks_count', function ($project) {
                return $project->tasks_count ?? 0;
            })->addColumn('pending_tasks_count', function ($project) {
                return $project->pending_tasks_count ?? 0;
            })->addColumn('completed_tasks_count', function ($project) {
                return $project->completed_tasks_count ?? 0;
            })->addColumn('tasks_sum_budget', function ($project) {
                return number_format($project->tasks_sum_budget ?? 0, 2);
            })->addColumn('pending_tasks_budget', function ($project) {
                return number_format($project->pending_tasks_budget ?? 0, 2);
            })->addColumn('completed_tasks_budget', function ($project) {
                return number_format($project->completed_tasks_budget ?? 0, 2);
            })->addColumn('tasks_avg_budget', function ($project) {
                return number_format($project->tasks_avg_budget ?? 0, 2);
            })->addColumn('pending_tasks_avg_budget', function ($project) {
                return number_format($project->pending_tasks_avg_budget ?? 0, 2);
            })->addColumn('completed_tasks_avg_budget', function ($project) {
                return number_format($project->completed_tasks_avg_budget ?? 0, 2);
            })->addColumn('tasks_min_budget', function ($project) {
                return number_format($project->tasks_min_budget ?? 0, 2);
            })->addColumn('pending_tasks_min_budget', function ($project) {
                return number_format($project->pending_tasks_min_budget ?? 0, 2);
            })->addColumn('completed_tasks_min_budget', function ($project) {
                return number_format($project->completed_tasks_min_budget ?? 0, 2);
            })->addColumn('tasks_max_budget', function ($project) {
                return number_format($project->tasks_max_budget ?? 0, 2);
            })->addColumn('pending_tasks_max_budget', function ($project) {
                return number_format($project->pending_tasks_max_budget ?? 0, 2);
            })->addColumn('completed_tasks_max_budget', function ($project) {
                return number_format($project->completed_tasks_max_budget ?? 0, 2);
            })->addColumn('tasks_exists', function ($project) {
                return $project->tasks_exists ? 'Yes' : 'No';
            })->addColumn('pending_tasks_exists', function ($project) {
                return $project->pending_tasks_exists ? 'Yes' : 'No';
            })->addColumn('completed_tasks_exists', function ($project) {
                return $project->completed_tasks_exists ? 'Yes' : 'No';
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
            ' . (auth()->user()->role === 'admin' ? '
             <form action="' . route('projects.generate-report', $project->id) . '" method="POST" class="generate-form">
                ' . csrf_field() . '
                <button type="submit" class="btn-generate-report">
                    Generate Report
                </button>
            </form>
            ' : '') . '
        </div>
    ';

            })->rawColumns(['actions', 'status', 'github_commit'])->toJson();
    }
}
