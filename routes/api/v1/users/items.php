<?php

use App\Http\Controllers\Api\User\ItemController;
use Illuminate\Support\Facades\Route;

Route::controller(ItemController::class)
    ->prefix('/v1/users/items')
    ->name('v1.users.items.')
    ->middleware(['auth:sanctum', 'valid.code'])
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/purchase', 'store')->name('store');
    });
