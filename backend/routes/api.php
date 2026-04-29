<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\TeamController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function (): void {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth:sanctum')->group(function (): void {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::put('/auth/me', [AuthController::class, 'updateMe']);
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/users', [UserController::class, 'index']);

    Route::apiResource('tasks', TaskController::class);
    Route::apiResource('projects', ProjectController::class);

    Route::get('/reports/tasks-summary', [ReportController::class, 'tasksSummary']);
    Route::get('/reports/productivity', [ReportController::class, 'productivity']);

    Route::middleware('role:admin,manager')->group(function (): void {
        Route::apiResource('users', UserController::class)->except(['index']);
        Route::get('/teams', [TeamController::class, 'index']);
        Route::post('/teams', [TeamController::class, 'store']);
        Route::post('/teams/{team}/members', [TeamController::class, 'assignMember']);
        Route::post('/projects/{project}/members', [ProjectController::class, 'assignMember']);
    });
});
