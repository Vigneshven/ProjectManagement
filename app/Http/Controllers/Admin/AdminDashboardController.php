<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\GenerateReportsRequest;
use App\Jobs\GenerateProjectReport;
use App\Models\Project;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class AdminDashboardController extends Controller
{
    //
    public function index()
    {
        $projects = Cache::remember('admin_dashboard_projects', 300, function () {
            return Project::select('id', 'name', 'updated_at')->latest()->get();
        });

        $reports = collect(Storage::files('reports'))->map(function ($path) {
            $filename = basename($path);

            preg_match('/\Aproject-(\d+)_(.+)\.txt\z/', $filename, $matches);

            return [
                'filename' => $filename,
                'project_name' => isset($matches[2]) ? str_replace('_', ' ', $matches[2]) : $filename,
                'generated_at' => Storage::lastModified($path),
            ];
        })->sortByDesc('generated_at')->values();

        $batches = DB::table('job_batches')->orderByDesc('created_at')->limit(3)->get()
            ->map(function ($batch) {
                if ($batch->failed_jobs > 0) {
                    $batch->status = 'Failed';
                } elseif ($batch->finished_at !== null) {
                    $batch->status = 'Completed';
                } elseif ($batch->pending_jobs === $batch->total_jobs) {
                    $batch->status = 'Pending';
                } else {
                    $batch->status = 'Processing';
                }

                $batch->progress = $batch->total_jobs > 0 ? round(($batch->total_jobs - $batch->pending_jobs) / $batch->total_jobs) * 100 : 0;
                return $batch;
            });

        $notifications = auth()->user()
            ->notifications()
            ->latest()
            ->take(5)->get();

        $unreadNotificationsCount = auth()->user()
            ->unreadNotifications()->count();

        return view('admin.dashboard', compact(
            'projects',
            'reports',
            'batches',
            'notifications',
            'unreadNotificationsCount'
        ));
    }

    public function generateReports(GenerateReportsRequest $request)
    {
        $validated = $request->validated();

        $projects = Project::whereIn('id', $validated['projects'])->get();

        $projects = $projects->filter(function ($project) {
            $filename = "reports/project-{$project->id}_{$project->name}.txt";
            return !Storage::exists($filename);
        });

        if ($projects->isEmpty()) {
            return redirect()
                ->back()
                ->with('success', 'Reports already exist for selected projects.');
        }

        $projectName = $projects->pluck('name')->implode(', ');

        $batchname = 'Reports: ' . $projectName;

        $batch = Bus::batch($projects->map(fn($project) => (new GenerateProjectReport($project))->onQueue('reports')))
            ->name($projectName)
            ->allowFailures()
            ->onQueue('reports')
            ->dispatch();
        return redirect()->back()->with('success', 'Selected project reports have been queued successfully');
    }

    public function viewReport($filename)
    {
        abort_unless(
            preg_match(
                '/\A(?:project-\d+_[a-zA-Z0-9 _-]+|daily-project-report-\d{4}-\d{2}-\d{2}-\d{2}-\d{2}-\d{2})\.txt\z/',
                $filename
            ),
            404
        );

        $path = 'reports/' . $filename;

        abort_unless(Storage::exists($path), 404);

        $content = Storage::get($path);

        return view('admin.reports.view', compact('content', 'filename'));
    }


    public function streamReports()
    {
        return response()->stream(function () {
            for ($i = 0; $i < 15; $i++) {
                if (connection_aborted()) {
                    break;
                }
                $batches = DB::table('job_batches')->orderByDesc('created_at')->limit(3)->get()
                    ->map(function ($batch) {
                        if ($batch->failed_jobs > 0) {
                            $batch->status = 'Failed';
                        } elseif ($batch->finished_at !== null) {
                            $batch->status = 'Completed';
                        } elseif ($batch->pending_jobs === $batch->total_jobs) {
                            $batch->status = 'Pending';
                        } else {
                            $batch->status = 'Processing';
                        }

                        $batch->progress = $batch->total_jobs > 0
                            ? round(
                                (($batch->total_jobs - $batch->pending_jobs)
                                    / $batch->total_jobs) * 100
                            )
                            : 0;
                        return $batch;
                    });
                echo "event:batch-updates\n";
                echo "data: " . json_encode($batches) . "\n\n";

                if (ob_get_level() > 0) {
                    ob_flush();
                }

                flush();
                sleep(2);
            }

        }, 200, [
            "Content-Type" => "text/event-stream",
            "Cache-Control" => "no-cache",
        ]);
    }

    public function markNotificationAsRead(string $notification)
    {
        $notification = auth()->user()
            ->notifications()
            ->findOrFail($notification);

        $notification->markAsRead();

        return redirect()->back();
    }
}
