<?php

namespace App\Jobs;

use App\Models\Project;
use Exception;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class GenerateProjectReport implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public $tries = 3;
    public $backoff = 5;

    public $timeout = 30;
    public $failOnTimeout = true;
    public function __construct(public Project $project)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //
        $project = $this->project;

        $tasks = $project->tasks()->get();

        $report = "PROJECT REPORT\n";
        $report .= "----------------------------\n\n";

        $report .= "PROJECT NAME : {$project->name}\n";
        $report .= "PROJECT DESCRIPTION : {$project->description}\n";
        $report .= "PROJECT STATUS : {$project->status}\n";
        $report .= "START DATE : {$project->start_date}\n";
        $report .= "END DATE : {$project->end_date}\n";
        $report .= "PROJECT BUDGET : {$project->budget}\n";
        $report .= "TOTAL TASKS : {$tasks->count()}\n\n";

        $report .= "TASKS DETAILS\n";
        $report .= "----------------------------\n\n";

        foreach ($tasks as $task) {
            $report .= "TITLE : {$task->title}\n";
            $report .= "STATUS : {$task->status}\n";
            $report .= "BUDGET : {$task->budget}\n\n";
        }

        Storage::put("reports/project-{$project->id}_{$project->name}.txt", $report);

    }
    // for adding custom tags in horizon
    public function tags(): array
    {
        return [
            'project-report',
            'project:' . $this->project->id,
            'status:' . $this->project->status,
        ];
    }
}
