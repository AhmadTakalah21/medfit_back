<?php

use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::controller(ReportController::class)
    ->prefix('/v1/psychologist/subscriptions/evaluate')
    ->name('v1.psychologist.subscriptions.evaluate')
    ->middleware(['auth:sanctum', 'check.role:psychologist'])
    ->group(function () {
        Route::get('/{id}', 'show')->name('evaluate.index');
        Route::post('/{id}', 'store')->name('evaluate.store');
    });
