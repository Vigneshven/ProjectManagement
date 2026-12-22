<?php

namespace App\Services;

use App\Contracts\AdminExportFormat;
use App\Contracts\ProjectExporter;
use App\Models\Project;
use App\Models\User;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminCsvProjectExporter implements ProjectExporter, AdminExportFormat
{
    public function export(User $user): StreamedResponse
    {
        $projects = Project::all([
            'projects.id',
            'projects.name',
            'projects.description',
            'projects.status',
            'projects.start_date',
            'projects.end_date',
            'projects.budget',
        ]);

        $filename = 'all-projects.csv';

        return response()->streamDownload(function () use ($projects) {
            $file = fopen('php://output', 'w');

            fputcsv($file, ['ID', 'Name', 'Description', 'Status', 'Start_Date', 'End_Date', 'Budget']);

            foreach ($projects as $project) {
                fputcsv($file, [
                    $project->id,
                    $project->name,
                    $project->description,
                    $project->status,
                    $project->start_date,
                    $project->end_date,
                    $project->budget,
                ]);
            }
            fclose($file);
        }, $filename);
    }

    public function format()
    {
        return 'csv';
    }

    public function name()
    {
        return 'CSV Export';
    }
}