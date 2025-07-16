<?php

use App\Http\Controllers\Api\Admin\NotificationController;
use App\Http\Controllers\Api\Dietitian\DietitianController;
use Illuminate\Support\Facades\Route;

Route::controller(DietitianController::class)
    ->prefix('/v1/dietitian')
    ->name('v1.dietitian.')
    ->middleware(['auth:sanctum', 'check.role:dietitian'])
    ->group(function () {
        // Get all subscribers assigned to the dietitian
        Route::get('/users/customers', 'getSubscribers')->name('subscribers.index');

        // Get detailed information about a specific subscriber
        Route::get('/subscribers/{subscriptionId}', 'getSubscriberDetails')->name('subscribers.show');

        // Update subscriber information (weight, height, etc.)
        Route::put('/subscribers/{subscriptionId}', 'updateSubscriber')->name('subscribers.update');

        // Get subscriber history (all information records and level changes)
        Route::get('/subscribers/{subscriptionId}/history', 'getSubscriberHistory')->name('subscribers.history');

        // Add points to subscribers
        Route::post('/points/add', 'addPoints')->name('points.add');
    });




Route::controller(NotificationController::class)
    ->prefix('/v1/dietitian/notifications')
    ->name('v1.dietitian.notifications.')
    ->middleware(['auth:sanctum', 'check.role:dietitian'])
    ->group(function () {
        Route::post('/send', 'sendToSubscribers')->name('send');
        Route::get('/', 'getForDietitian')->name('get');
    });
