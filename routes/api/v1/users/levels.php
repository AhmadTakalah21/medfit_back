<?php

use App\Http\Controllers\Api\User\LevelController;
use Illuminate\Support\Facades\Route;

Route::controller(LevelController::class)
    ->name('v1.users.levels.')
    ->middleware('auth:sanctum')
    ->prefix('v1/users/levels')
    ->group(function () {
        Route::get('/', 'index')->name('index');
    });
