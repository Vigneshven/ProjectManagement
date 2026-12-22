<?php

namespace App\Providers;

use App\Contracts\ProjectExporter;
use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\ProjectController;
use App\Models\Project;
use App\Observers\ProjectObserver;
use App\Services\AdminCsvProjectExporter;
use App\Services\CsvProjectExporter;
use App\Services\ExcelProjectExporter;
use App\Services\ExportConfiguration;
use App\Services\ExportService;
use App\Services\ExportTracker;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        $this->app->bind(
            ProjectExporter::class,
            CsvProjectExporter::class
        );

        // contextual binding

        $this->app->when(ProjectController::class)
            ->needs(ProjectExporter::class)
            ->give(CsvProjectExporter::class);

        $this->app->when(AdminProjectController::class)
            ->needs(ProjectExporter::class)
            ->give(ExcelProjectExporter::class);

        // instance() ->manually created object resolved by laravel 

        $exportConfig = new ExportConfiguration(
            formats: ['csv', 'excel'],
            defaultFormat: 'csv',
            filenamePrefix: 'all-projects',
        );
        $this->app->instance(
            ExportConfiguration::class,
            $exportConfig
        );

        // tag -> for group exporter to solve all at once
        $this->app->tag([
            AdminCsvProjectExporter::class,
            ExcelProjectExporter::class,
        ], 'admin-exporters');

        // scope
        $this->app->scoped(ExportTracker::class);

        // primitive binding
        $this->app->when(ExportService::class)
            ->needs('$format')
            ->give('csv');

        $this->app->when(ExportService::class)
            ->needs('$maxRecords')
            ->give("1000");

        // beforeresolving callbacks
        // $this->app->beforeResolving(ExportService::class, function ($abstract, $parameter, $app) {
        //     logger('Before resolving Exportservice');
        // });

        // resolving callbacks

        // $this->app->resolving(ExportService::class, function ($service, $app) {
        //     logger('Exportservice has been resolved');
        // });

        // resolving callbacks without class

        // $this->app->resolving(function ($object, $app) {
        //     if (is_object($object)) {
        //         logger('A service was resolved' . get_class($object));
        //     }
        // });

        // afterresolving callbacks

        // $this->app->afterResolving(ExportService::class, function ($service, $app) {
        //     logger('After resolving Exportservice');
        // });

        // $this->app->afterResolving(function ($object, $app) {
        //     if (is_object($object)) {
        //         logger('After resolving: ' . get_class($object));
        //     }
        // });

        // alias

        $this->app->singleton(ExportService::class);

        $this->app->alias(ExportService::class, 'exporter');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        Model::preventLazyLoading(!app()->isProduction());
        Project::observe(ProjectObserver::class);

        View::composer('layouts.app', function ($view) {
            if (auth()->check() && auth()->user()->role === 'admin') {
                $user = auth()->user();

                $notifications = $user->notifications()
                    ->latest()
                    ->take(5)
                    ->get();

                $unreadNotificationsCount = $user->unreadNotifications()->count();
            } else {
                $notifications = collect();
                $unreadNotificationsCount = 0;
            }
            $view->with([
                'notifications' => $notifications,
                'unreadNotificationsCount' => $unreadNotificationsCount,
            ]);
        });
    }
}
