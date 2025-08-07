<?php

use App\Http\Controllers\Api\User\AdvertisementController;
use Illuminate\Support\Facades\Route;

Route::controller(AdvertisementController::class)
    ->prefix('/v1/users/advertisements')
    ->name('v1.users.advertisements.')
    ->middleware(['auth:sanctum', 'valid.code'])
    ->group(function () {
        Route::get('/', 'index')->name('index');
    });
