<?php

use App\Http\Controllers\Api\Admin\NotificationController;
use Illuminate\Support\Facades\Route;



Route::controller(NotificationController::class)
    ->prefix('/v1/admin/notifications')
    ->name('v1.admin.notifications.')
    ->middleware(['auth:sanctum', 'check.role:admin'])
    ->group(function () {
        Route::post('/send', 'send')->name('send');
        Route::get('/', 'getForAdmin')->name('get');
        Route::get('/num-of-not-read', 'numOfNotRead')->name('num-of-not-read');
        Route::get('/{id}', 'show');
    });
