<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Admin\{
    ClassController,
    SectionController,
};
use App\Http\Middleware\RoleMiddleware;

Route::prefix('v1')->group(function () {

    // Public routes
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login',    [AuthController::class, 'login']);

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/auth/me',    [AuthController::class, 'me']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);

        Route::middleware(RoleMiddleware::class . ':admin')
            ->prefix('admin')
            ->group(function () {
                Route::apiResource('classes', ClassController::class);
                Route::apiResource('sections', SectionController::class);
        });
    });
});
