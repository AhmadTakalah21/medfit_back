<?php

use App\Http\Controllers\Api\Admin\AdvertisementController;
use Illuminate\Support\Facades\Route;
use Illuminate\Routing\Middleware\SubstituteBindings;

Route::controller(AdvertisementController::class)
    ->prefix('/v1/admin/advertisements')
    ->name('v1.admin.advertisements.')
    ->middleware(['auth:sanctum', 'check.role:admin'])
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/{advertisement}', 'show')->name('show');
        Route::put('/{advertisement}', 'update')->name('update');
        Route::delete('/{advertisement}', 'destroy')->name('destroy');
    });
