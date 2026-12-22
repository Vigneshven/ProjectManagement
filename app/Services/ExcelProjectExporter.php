<?php

namespace App\Services;

use App\Contracts\AdminExportFormat;
use App\Contracts\ProjectExporter;
use App\Models\Project;
use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Facades\Excel;

class ExcelProjectExporter implements ProjectExporter, AdminExportFormat
{

    public function export(User $user)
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

        $export = new class ($projects) implements FromCollection, WithHeadings {

            public function __construct(private $projects)
            {

            }

            public function collection()
            {
                return $this->projects;
            }

            public function headings(): array
            {
                return [
                'ID',
                'Name',
                'Description',
                'status',
                'Start Date',
                'End Date',
                'Budget',
                ];
            }
        };

        return Excel::download($export, 'projects.xlsx');
    }

    public function format()
    {
        return 'excel';
    }

    public function name()
    {
        return 'Excel Export';
    }

}