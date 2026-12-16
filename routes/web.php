<?php

use App\Http\Controllers\Api\ProjectDataTableController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskDataTableController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::view('/', 'home');

Route::view('/about', 'about');

Route::view('/projects-datatable', 'projects.datatables');

Route::get("/projects", [ProjectController::class, 'index'])->name('projects.index');

Route::get("/projects/create", [ProjectController::class, 'create'])->name('projects.create');

Route::post("/projects", [ProjectController::class, 'store'])->name('projects.store');

Route::get("/projects/{project}", [ProjectController::class, 'show'])->name('projects.show');

Route::get("/projects/{project}/edit", [ProjectController::class, 'edit'])->name('projects.edit');

Route::put("/projects/{project}", [ProjectController::class, 'update'])->name('projects.update');

Route::delete("/projects/{project}", [ProjectController::class, 'destroy'])->name('projects.destroy');

// yajra datatables endpoints

Route::get('/projects-datatable', [ProjectDataTableController::class, 'index']);

Route::get('/projects/{project}/tasks-datatable', [TaskDataTableController::class, 'index']);

// comments loading using nested eager loading

Route::get('/projects/{project}/tasks/{task}', [TaskController::class, 'show']);

// tasks

Route::post('/projects/{project}/tasks', [ProjectController::class, 'storeTask'])
    ->name('projects.tasks.store');

// bulk task

Route::post('/projects/{project}/tasks/bulk', [ProjectController::class, 'storeBulkTasks'])
    ->name('projects.tasks.bulk.store');

// edit task

Route::get('/projects/{project}/tasks/{task}/edit', [ProjectController::class, 'editTask'])
    ->name('projects.tasks.edit');

Route::put('/projects/{project}/tasks/{task}', [ProjectController::class, 'updateTask'])
    ->name('projects.tasks.update');

Route::delete('/projects/{project}/tasks/{task}', [ProjectController::class, 'destroyTask'])
    ->name('projects.tasks.destroy');