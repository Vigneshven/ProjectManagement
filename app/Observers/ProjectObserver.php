<?php

namespace App\Observers;

use App\Models\Project;
use Illuminate\Support\Facades\Cache;

class ProjectObserver
{
    /**
     * Summary of creating
     * executes before the database insert.
     */
    public function creating(Project $project): void
    {
        //
        logger('Project is about to be created: ' . $project->name);
    }

    /**
     * Handle the Project "created" event.
     */
    public function created(Project $project): void
    {
        //
        logger('A new project was created: ' . $project->name);
    }

    /**
     * Summary of saving
     * Before create or update
     */
    public function saving(Project $project): void
    {
        logger('Project is being saved: ' . $project->name);
    }

    /**
     * Summary of saved
     * After create or update
     */
    public function saved(Project $project): void
    {
        logger('Project has been saved: ' . $project->name);

        Cache::forget('admin_dashboard_projects');

    }

    /**
     * Summary of updating
     * runs before saving the changes
     */
    public function updating(Project $project): void
    {
        logger('Project is about to be updated: ' . $project->name);
    }


    /**
     * Handle the Project "updated" event.
     */
    public function updated(Project $project): void
    {
        //
        logger('Project was updated: ' . $project->name);

        Cache::forget('admin_dashboard_projects');
    }

    /**
     * Summary of deleting
     * runs before deletion
     */
    public function deleting(Project $project): void
    {
        logger('Project is about to be deleted: ' . $project->name);
    }

    /**
     * Handle the Project "deleted" event.
     */
    public function deleted(Project $project): void
    {
        //
        logger('Project was deleted: ' . $project->name);

        Cache::forget('admin_dashboard_projects');
    }

    /**
     * Handle the Project "restored" event.
     */
    public function restored(Project $project): void
    {
        //
    }

    /**
     * Handle the Project "force deleted" event.
     */
    public function forceDeleted(Project $project): void
    {
        //
    }
}
