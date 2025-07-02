<?php

use App\Http\Controllers\Api\user\AdvertisementController;
use Illuminate\Support\Facades\Route;

Route::controller(AdvertisementController::class)
    ->prefix('/v1/user/advertisements')
    ->name('v1.user.advertisements.')
    ->middleware(['auth:sanctum'])
    ->group(function () {
        Route::get('/', 'index')->name('index');
    });
