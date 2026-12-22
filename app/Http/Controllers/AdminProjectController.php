<?php

namespace App\Http\Controllers;

use App\Contracts\ProjectExporter;
use App\Services\AdminCsvProjectExporter;
use App\Services\ExcelProjectExporter;
use Illuminate\Http\Request;

class AdminProjectController extends Controller
{
    //

    public function __construct(private ProjectExporter $projectExporter)
    {

    }

    public function export()
    {
        return $this->projectExporter->export(auth()->user());
    }

    public function exportCenter()
    {
        $exporters = app()->tagged('admin-exporters');

        $availableExporters = [];

        foreach ($exporters as $exporter) {
            $availableExporters[] = [
                'format' => $exporter->format(),
                'name' => $exporter->name(),
            ];
        }
        return view('admin.export-center', compact('availableExporters'));
    }

    public function downloadExport(string $format)
    {
        $exporterClass = match ($format) {
            'csv' => AdminCsvProjectExporter::class,
            'excel' => ExcelProjectExporter::class,
            default => abort(404, 'Unsupported format'),
        };

        $exporter = app()->make($exporterClass);

        return $exporter->export(auth()->user());

    }
}
