<?php

use App\Http\Controllers\Api\Admin\LevelController;
use Illuminate\Support\Facades\Route;

Route::controller(LevelController::class)
    ->prefix('/v1/admin/levels')
    ->name('v1.admin.levels.')
    ->middleware(['auth:sanctum', 'check.role:admin'])
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/{level}', 'show')->name('show');
        Route::post('/{level}', 'update')->name('update');
        Route::delete('/{level}', 'destroy')->name('destroy');
    });
