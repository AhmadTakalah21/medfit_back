<?php

use App\Http\Controllers\Api\Admin\CodeController;
use Illuminate\Support\Facades\Route;

Route::controller(CodeController::class)
    ->prefix('v1/admin/codes')
    ->name('v1.admin.codes.')
    ->middleware(['auth:sanctum', 'check.role:admin'])
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/{code}', 'show')->name('show');
        Route::put('/{code}', 'update')->name('update');
        Route::delete('/{code}', 'destroy')->name('destroy');
    });

    