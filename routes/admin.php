<?php

use App\Http\Controllers\Admin\Auth\LoginController;

use App\Http\Controllers\Admin\Client\ClientController;
use App\Http\Controllers\Admin\Dashboard\DashboardController;
use App\Http\Controllers\Admin\Follow\FollowUpController;
use App\Http\Controllers\Admin\Report\ReportController;
use App\Http\Controllers\Admin\User\UserController;
use App\Http\Middleware\CheckJwtToken;
use Illuminate\Support\Facades\Route;









Route::prefix('v1/admin')->middleware('auth:api')->group(function () {
    Route::apiResource('clients', ClientController::class);
    Route::delete('clients/{client}/documents/{document}', [\App\Http\Controllers\Admin\Client\ClientDocumentController::class, 'destroy']);
    Route::get('users/sales-agents', [\App\Http\Controllers\Admin\User\UserController::class, 'salesAgents']);
    Route::apiResource('users', UserController::class)->names('user');
    Route::get('reports/performance', [ReportController::class, 'performance']);
    Route::get('reports/notes-log', [ReportController::class, 'notesLog']);
    Route::get('/follow-ups', [FollowUpController::class, 'index']);
    Route::get('dashboard', [DashboardController::class, 'index']);
});

Route::prefix('v1/admin')->group(function () {
    Route::post('login', [LoginController::class, 'login']);
    Route::get('me', [LoginController::class, 'me'])->middleware(CheckJwtToken::class);
    Route::apiResource('clients', ClientController::class)->names('client');
});

Route::prefix('v1')->group(function () {});
