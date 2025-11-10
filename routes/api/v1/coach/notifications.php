<?php

use App\Http\Controllers\Api\Admin\NotificationController;
use Illuminate\Support\Facades\Route;




Route::controller(NotificationController::class)
    ->prefix('/v1/coach/notifications')
    ->name('v1.coach.notifications.')
    ->middleware(['auth:sanctum', 'check.role:coach'])
    ->group(function () {
        Route::post('/send', 'sendToSubscribers')->name('send');
        Route::get('/', 'getForCoach')->name('get');
        Route::get('/{id}', 'show');
        Route::get('/num-of-not-read', 'numOfNotRead')->name('num-of-not-read');
    });
