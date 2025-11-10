<?php

use App\Http\Controllers\Api\Admin\NotificationController;
use Illuminate\Support\Facades\Route;

Route::controller(NotificationController::class)
    ->prefix('/v1/doctor/notifications')
    ->name('v1.doctor.notifications.')
    ->middleware(['auth:sanctum', 'check.role:doctor'])
    ->group(function () {
        Route::post('/send', 'sendToSubscribers')->name('send');
        Route::get('/', 'getForCoach')->name('get');
        Route::get('/num-of-not-read', 'numOfNotRead')->name('num-of-not-read');
        Route::get('/{id}', 'show');
    });
