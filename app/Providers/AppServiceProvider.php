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
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\ServiceProvider;
use View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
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


        // scope
        $this->app->scoped(ExportTracker::class);

        // primitive binding
        $this->app->when(ExportService::class)
            ->needs('$format')
            ->give('csv');

        $this->app->when(ExportService::class)
            ->needs('$maxRecords')
            ->give("1000");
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

        // macro - to add custom methods in collection,request,query builder

        // using collection
        Collection::macro('uppercaseNames', function () {
            return $this->map(function ($item) {
                return strtoupper($item);
            });
        });

        // using query builder
        Builder::macro('completedProjects', function () {
            return $this->where('status', 'completed');
        });
    }
}
