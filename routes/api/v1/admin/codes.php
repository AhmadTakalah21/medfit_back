<?php

use App\Http\Controllers\Api\Admin\CodeController;
use Illuminate\Support\Facades\Route;

Route::controller(CodeController::class)
    ->prefix('v1/admin/codes')
    ->name('v1.admin.codes.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/{id}', 'show')->name('show');
        Route::put('/{id}', 'update')->name('update');
        Route::delete('/{id}', 'destroy')->name('destroy');
    });
