<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Routes publiques (authentification)
Route::prefix('auth')->group(function () {
    Route::post('/register-tenant', [AuthController::class, 'registerTenant']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Routes protégées par authentification
Route::middleware(['auth:sanctum', \App\Http\Middleware\TenantHeader::class])->group(function () {

    // Auth
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Users (invitation/gestion des utilisateurs)
    Route::apiResource('users', UserController::class);

    // Projects
    Route::apiResource('projects', ProjectController::class);

    // Tasks
    Route::prefix('projects/{project}/tasks')->group(function () {
        Route::get('/', [TaskController::class, 'index']);
        Route::post('/', [TaskController::class, 'store']);
    });

    Route::prefix('tasks')->group(function () {
        Route::get('/{task}', [TaskController::class, 'show']);
        Route::patch('/{task}', [TaskController::class, 'update']);
        Route::delete('/{task}', [TaskController::class, 'destroy']);
    });
});
