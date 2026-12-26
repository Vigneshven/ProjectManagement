<?php

namespace App\Console\Commands;

use App\Models\Project;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class GenerateDailyProjectReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'project:generate-report';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate a daily project report';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $projects = Project::select('id', 'name', 'status', 'budget')->get();

        $totalProjects = Project::count();

        $pendingProjects = Project::where('status', 'pending')->count();
        $completedProjects = Project::where('status', 'completed')->count();

        $totalBudget = Project::sum('budget');

        $report = "Daily Project Report Generation" . "\n";
        $report .= "Generated At: " . now() . "\n";
        $report .= "Pending Projects: " . $pendingProjects . "\n";
        $report .= "Completed Projects: " . $completedProjects . "\n";
        $report .= "Total Budget: " . $totalBudget . "\n";
        $report .= "Total Projects: " . $totalProjects . "\n\n";

        foreach ($projects as $project) {
            $report .= "Project ID: " . $project->id . "\n";
            $report .= "Name: " . $project->name . "\n";
            $report .= "Status: " . $project->status . "\n";
            $report .= "Budget: " . $project->budget . "\n";
            $report .= "------------------------------------\n";
        }

        $filename = 'daily-project-report-' . now()->format('Y-m-d-H-i-s') . '.txt';

        Storage::disk('local')->put('reports/' . $filename, $report);

        $this->info('Report Generated Successfully', $filename);

        return Command::SUCCESS;
    }
}
