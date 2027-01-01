<?php

use App\Models\Task;
use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('admin.{id}', function ($user, $id) {
    return $user->role === 'admin' &&
        (int) $user->id === (int) $id;
});


Broadcast::channel('projects.{projectId}', function ($user, $projectId) {
    if ($user->role === 'admin') {
        return [
            'id' => $user->id,
            'name' => $user->name,
        ];
    }

    return $user->projects()
        ->where('projects.id', $projectId)
        ->exists() ?
        [
            'id' => $user->id,
            'name' => $user->name,
        ]
        : false;
});

Broadcast::channel('tasks.{taskId}', function ($user, $taskId) {
    $task = Task::find($taskId);

    if (!$task) {
        return false;
    }

    if ($user->role === 'admin') {
        return [
            'id' => $user->id,
            'name' => $user->name,
        ];
    }

    return $user->projects()
        ->where('projects.id', $task->project_id)
        ->exists() ? [
        'id' => $user->id,
        'name' => $user->name,
    ] : false;
});