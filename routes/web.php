<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CommandCenterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('command-center');
});

Route::get('/setup-db-migrate', [CommandCenterController::class, 'setupMigrate'])
    ->withoutMiddleware([\Illuminate\Session\Middleware\StartSession::class]);

Route::prefix('api')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/setup-admin', [AuthController::class, 'setupAdmin']);
    Route::post('/auth/login-admin', [AuthController::class, 'loginAdmin']);
    Route::post('/auth/login-staff', [AuthController::class, 'loginStaff']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    Route::get('/state/bootstrap', [CommandCenterController::class, 'bootstrap']);
    Route::post('/state/sync', [CommandCenterController::class, 'syncCoreState']);
    Route::post('/leave-overtime/sync', [CommandCenterController::class, 'syncLeaveOvertime']);
    Route::post('/tasks-calendar/sync', [CommandCenterController::class, 'syncTasksAndCalendar']);
    Route::post('/upload/media', [CommandCenterController::class, 'uploadMedia']);
    Route::get('/cron/rollover', [CommandCenterController::class, 'cronRollover']);
    Route::get('/setup/migrate', [CommandCenterController::class, 'setupMigrate']);
});
