<?php

use App\Http\Controllers\Api\Doctor\DoctorController;
use Illuminate\Support\Facades\Route;

Route::controller(DoctorController::class)
    ->prefix('/v1/doctor')
    ->name('v1.doctor.')
    ->middleware(['auth:sanctum', 'check.role:doctor'])
    ->group(function () {
        // Get all subscribers assigned to the dietitian
        Route::get('/users/customers', 'getSubscribers')->name('subscribers.index');

        // Get detailed information about a specific subscriber
        Route::get('/subscribers/{subscriberId}', 'getSubscriberDetails')->name('subscribers.show');

        // Update subscriber information (weight, height, etc.)
        Route::put('/subscribers/{subscriberId}', 'updateSubscriber')->name('subscribers.update');

        // Get subscriber history (all information records and level changes)
        Route::get('/subscribers/{subscriberId}/history', 'getSubscriberHistory')->name('subscribers.history');

        // Add points to subscribers
        Route::post('/points/add', 'addPoints')->name('points.add');
    });
