<?php

use App\Events\TestBroadcastEvent;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Api\ProjectDataTableController;
use App\Http\Controllers\AuthController;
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


Route::middleware('guest')->group(function () {
    // auth -register

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    // auth - login

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->middleware('can:admin-access')
            ->name('admin.dashboard');

        Route::post('/dashboard/generate-report', [AdminDashboardController::class, 'generateReports'])
            ->middleware('can:admin-access')
            ->name('admin.generate-reports');

        Route::get('/reports/stream', [AdminDashboardController::class, 'streamReports'])
            ->middleware('can:admin-access')
            ->name('admin.reports.stream');

        Route::get('/reports/{filename}', [AdminDashboardController::class, 'viewReport'])
            ->middleware('can:admin-access')
            ->name('admin.reports.view');

        Route::post('/project/{project}/generate-report', [ProjectController::class, 'generateReport'])
            ->middleware('can:admin-access')
            ->name('projects.generate-report');

        Route::patch('/notifications/{notification}/read', [AdminDashboardController::class, 'markNotificationAsRead'])
            ->middleware('can:admin-access')
            ->name('admin.notifications.read');
    });




    Route::view('/projects-datatable', 'projects.datatables');

    Route::get("/projects", [ProjectController::class, 'index'])->name('projects.index');

    Route::get("/projects/create", [ProjectController::class, 'create'])->name('projects.create');

    Route::post("/projects", [ProjectController::class, 'store'])->name('projects.store');

    Route::get("/projects/{project}", [ProjectController::class, 'show'])->middleware('can:view,project')->name('projects.show');

    Route::middleware('can:update,project')->group(function () {
        Route::get("/projects/{project}/edit", [ProjectController::class, 'edit'])->name('projects.edit');

        Route::put("/projects/{project}", [ProjectController::class, 'update'])->name('projects.update');
    });

    Route::delete("/projects/{project}", [ProjectController::class, 'destroy'])->middleware('can:delete,project')->name('projects.destroy');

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

    // add task comments

    Route::post('/projects/{project}/tasks/{task}/comments',[TaskController::class,'storeComment'])
    ->name('projects.tasks.comment.store');

    // auth - logout

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});

Route::get('/test-broadcast', function () {
    TestBroadcastEvent::dispatch();

    return view('test-broadcast');
});