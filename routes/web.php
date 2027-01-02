<?php

use App\Events\TestBroadcastEvent;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\Api\ProjectDataTableController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GitHubCommitController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskDataTableController;
use App\Services\ExportTracker;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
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

Route::view('/', 'home')->name('project.home');

Route::view('/about', 'about')->name('project.about');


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
    Route::middleware(['log.completed', 'can:admin-access', 'check.role:admin'])->prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('admin.dashboard');

        Route::post('/dashboard/generate-report', [AdminDashboardController::class, 'generateReports'])
            ->name('admin.generate-reports');

        Route::get('/reports/stream', [AdminDashboardController::class, 'streamReports'])
            ->name('admin.reports.stream');

        Route::get('/reports/{filename}', [AdminDashboardController::class, 'viewReport'])
            ->name('admin.reports.view');

        Route::post('/project/{project}/generate-report', [ProjectController::class, 'generateReport'])
            ->name('projects.generate-report');

        Route::patch('/notifications/{notification}/read', [AdminDashboardController::class, 'markNotificationAsRead'])
            ->name('admin.notifications.read');

        //project excel exports 

        Route::get('/projects/export', [AdminProjectController::class, 'export'])
            ->name('admin.projects.export');

        // admin export-center

        Route::get('/export-center', [AdminProjectController::class, 'exportCenter'])
            ->name('admin.export-center');

        // download

        Route::get('/export-center/{format}', [AdminProjectController::class, 'downloadExport'])
            ->name('admin.projects.export.format');

    });

    // yajra datatables endpoints

    Route::get('/projects-datatable', [ProjectDataTableController::class, 'index']);

    Route::middleware('check.role:admin,user')->prefix('projects')->group(function () {

        // project trash

        Route::get("/trash", [ProjectController::class, 'trash'])->name('projects.trash');

        // project restore

        Route::post("/{id}/restore", [ProjectController::class, 'restore'])->name('projects.restore');

        // project force delete

        Route::delete("/{id}/force-delete", [ProjectController::class, 'forceDelete'])->name('projects.force-delete');

        Route::get("/", [ProjectController::class, 'index'])->name('projects.index');

        Route::get("/create", [ProjectController::class, 'create'])->name('projects.create');

        Route::post("/", [ProjectController::class, 'store'])->name('projects.store');

        // export csv file for projects

        Route::get('/export', [ProjectController::class, 'export'])
            ->middleware('can:view-projects')
            ->name('projects.export');

        Route::get("/{project}", [ProjectController::class, 'show'])->middleware('can:view,project')->name('projects.show');

        Route::delete("/{project}", [ProjectController::class, 'destroy'])->middleware('can:delete,project')->name('projects.destroy');

        Route::middleware('can:update,project')->group(function () {
            Route::get("/{project}/edit", [ProjectController::class, 'edit'])->name('projects.edit');

            Route::put("/{project}", [ProjectController::class, 'update'])->name('projects.update');
        });

        Route::get('/{project}/tasks-datatable', [TaskDataTableController::class, 'index']);

        // comments loading using nested eager loading

        Route::get('/{project}/tasks/{task}', [TaskController::class, 'show']);

        // tasks

        Route::post('/{project}/tasks', [ProjectController::class, 'storeTask'])
            ->name('projects.tasks.store');

        // bulk task

        Route::post('/{project}/tasks/bulk', [ProjectController::class, 'storeBulkTasks'])
            ->name('projects.tasks.bulk.store');

        // edit task

        Route::get('/{project}/tasks/{task}/edit', [ProjectController::class, 'editTask'])
            ->name('projects.tasks.edit');

        Route::put('/{project}/tasks/{task}', [ProjectController::class, 'updateTask'])
            ->name('projects.tasks.update');

        Route::delete('/{project}/tasks/{task}', [ProjectController::class, 'destroyTask'])
            ->name('projects.tasks.destroy');

        // add task comments

        Route::post('/{project}/tasks/{task}/comments', [TaskController::class, 'storeComment'])
            ->name('projects.tasks.comment.store');

        // create GitHub branch for task

        Route::post('/{project}/tasks/{task}/github-branch', [
            TaskController::class,
            'createGithubBranch'
        ])->name('projects.tasks.github-branch');

        Route::delete(
            '/{project}/tasks/{task}/github-branch',
            [TaskController::class, 'unlinkGithubBranch']
        )->name('projects.tasks.github-branch.unlink');

        // get existing branch if its have linked repo

        Route::get(
            '/{project}/github-branches',
            [TaskController::class, 'getGithubBranches']
        )->name('projects.github-branches');

        Route::post(
            '/{project}/tasks/{task}/github-branch/link',
            [TaskController::class, 'linkGithubBranch']
        )->name('projects.tasks.github-branch.link');
    });

    // auth - logout

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // external api

    Route::get('/github-commits', [GitHubCommitController::class, 'index']);
});

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});

Route::get('/test-broadcast', function () {
    TestBroadcastEvent::dispatch();

    return view('test-broadcast');
});

Route::get('/test-scoped', function () {
    $first = app(ExportTracker::class);
    $second = app(ExportTracker::class);

    return [
        'first_id' => spl_object_id($first),
        'second_id' => spl_object_id($second),
        'same_instance' => $first === $second,
    ];
});