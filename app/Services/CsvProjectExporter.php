<?php

namespace App\Services;

use App\Contracts\ProjectExporter;
use App\Models\User;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CsvProjectExporter implements ProjectExporter
{

    public function export(User $user): StreamedResponse
    {
        $projects = $user->projects()->get();

        $filename = 'projects.csv';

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
}