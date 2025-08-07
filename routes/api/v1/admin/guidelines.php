<?php

use App\Http\Controllers\Api\Admin\GuidelineController;
use Illuminate\Support\Facades\Route;

Route::controller(GuidelineController::class)
    ->prefix('/v1/admin/guidelines')
    ->name('v1.admin.guidelines.')
    ->middleware(['auth:sanctum', 'check.role:admin'])
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/{guideline}', 'show')->name('show');
        Route::put('/{guideline}', 'update')->name('update');
        Route::delete('/{guideline}', 'destroy')->name('destroy');
    });
