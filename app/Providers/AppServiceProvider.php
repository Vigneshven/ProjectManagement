<?php

namespace App\Providers;

use App\Contracts\ProjectExporter;
use App\Models\Project;
use App\Observers\ProjectObserver;
use App\Services\CsvProjectExporter;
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
