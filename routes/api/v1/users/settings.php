<?php

use App\Http\Controllers\Api\SettingController;
use Illuminate\Support\Facades\Route;

Route::controller(SettingController::class)
    ->prefix('/v1/users/settings')
    ->name('v1.users.settings.')
    // ->middleware(['auth:sanctum'])
    ->group(function () {
        Route::get('/', 'show')->name('show');
    });
