<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\ProjectDataTableController;
use App\Http\Controllers\Api\UserDashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum', 'can:user-access'])->group(function () {

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // dashboard

    Route::get('/user/dashboard', [UserDashboardController::class, 'index']);

    Route::get('/projects', [ProjectController::class, 'index'])->middleware('abilities:projects:read');

    Route::post('/projects', [ProjectController::class, 'store'])->middleware('abilities:projects:create');

    Route::put('/projects/{project}', [ProjectController::class, 'update'])->middleware('abilities:projects:update');

    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->middleware('abilities:projects:delete');

    // auth

    Route::post('/logout', [AuthController::class, 'logout']);
});