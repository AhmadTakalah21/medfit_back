<?php

use App\Http\Controllers\Api\User\NotificationController;
use Illuminate\Support\Facades\Route;

Route::controller(NotificationController::class)
    ->prefix('v1/users/notifications')
    ->name('v1.users.notifications.')
    ->middleware('auth:sanctum')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{id}', 'show');
        Route::get('/num-of-not-read', 'numOfNotRead')->name('num-of-not-read');
    });
