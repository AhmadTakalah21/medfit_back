<?php

use App\Http\Controllers\Api\Admin\ItemController;
use Illuminate\Support\Facades\Route;

Route::controller(ItemController::class)
    ->prefix('/v1/admin/items')
    ->name('v1.admin.items.')
    ->middleware(['auth:sanctum', 'check.role:admin'])
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/{item}', 'show')->name('show');
        Route::put('/{item}', 'update')->name('update');
        Route::delete('/{item}', 'destroy')->name('destroy');
    });
