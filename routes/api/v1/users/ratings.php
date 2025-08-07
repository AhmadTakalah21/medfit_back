<?php

use App\Http\Controllers\RatingController;
use Illuminate\Support\Facades\Route;

Route::controller(RatingController::class)
    ->prefix('/v1/users/ratings')
    ->name('v1.users.ratings.')
    ->middleware(['auth:sanctum', 'check.role:user', 'valid.code'])
    ->group(function () {
        Route::post('/', 'store')->name('store');
    });
