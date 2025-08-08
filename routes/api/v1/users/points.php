<?php

use App\Http\Controllers\Api\User\PointController;
use Illuminate\Support\Facades\Route;

Route::controller(PointController::class)
    ->prefix('/v1/users/points')
    ->name('v1.users.points.')
    ->middleware(['auth:sanctum'])
    ->group(function () {
        Route::get('/', 'getPointsData')->name('get');
    });
