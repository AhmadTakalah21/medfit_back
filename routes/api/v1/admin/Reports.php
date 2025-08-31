<?php

use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::controller(ReportController::class)
    ->prefix('/v1/admin/subscriptions/evaluate')
    ->name('v1.admin.subscriptions.evaluate')
    ->middleware(['auth:sanctum', 'check.role:admin'])
    ->group(function () {
        Route::get('/{id}', 'show');
    });
