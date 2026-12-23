<?php

namespace App\Providers;

use App\Contracts\ProjectExporter;
use App\Services\AdminCsvProjectExporter;
use App\Services\CsvProjectExporter;
use App\Services\ExcelProjectExporter;
use Illuminate\Support\ServiceProvider;

class ExportServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            ProjectExporter::class,
            CsvProjectExporter::class
        );

        // tag -> for group exporter to solve all at once
        $this->app->tag([
            AdminCsvProjectExporter::class,
            ExcelProjectExporter::class,
        ], 'admin-exporters');
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
