<?php

use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\ProjectDataTableController;
use App\Http\Controllers\GitHubWebhookController;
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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/github/webhook', [GitHubWebhookController::class, 'handle']);

Route::get('/projects', [ProjectController::class, 'index']);

Route::post('/projects', [ProjectController::class, 'store']);

Route::put('/projects/{project}', [ProjectController::class, 'update']);

Route::delete('/projects/{project}', [ProjectController::class, 'destroy']);