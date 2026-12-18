<?php

namespace App\Listeners;

use App\Events\ProjectCreated;
use App\Models\User;
use App\Notifications\ProjectCreatedNotification;

class NotifyAdmins
{

    /**
     * Handle the event.
     */
    public function handle(ProjectCreated $event): void
    {
        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            $admin->notify(
                new ProjectCreatedNotification($event->project, $event->user)
            );
        }
    }
}
