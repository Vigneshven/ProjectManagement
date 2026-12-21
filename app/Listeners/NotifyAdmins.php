<?php

namespace App\Listeners;

use App\Events\AdminNotificationEvent;
use App\Events\ProjectCreated;
use App\Models\User;
use App\Notifications\ProjectCreatedNotification;
use Illuminate\Support\Str;

class NotifyAdmins
{

    /**
     * Handle the event.
     */
    public function handle(ProjectCreated $event): void
    {
        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            $notification = new ProjectCreatedNotification($event->project, $event->user);

            $notification->id = (string) Str::uuid();

            $admin->notify($notification);

            $savedNotification = $admin->notifications()
                ->findOrFail($notification->id);

            AdminNotificationEvent::dispatch(
                $admin,
                $event->project,
                $event->user,
                $notification->id,
                $savedNotification->created_at,
            );
        }
    }
}
