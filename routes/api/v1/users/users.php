<?php

use App\Http\Controllers\Api\User\UserController;
use Illuminate\Support\Facades\Route;

Route::controller(UserController::class)
    ->prefix('v1/users')
    ->name('v1.users.')
    ->group(function () {
        Route::post('/', 'store')->name('store');
    });
