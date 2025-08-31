<?php

use App\Http\Controllers\Api\Admin\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::controller(SubscriptionController::class)
    ->prefix('/v1/admin/subscriptions')
    ->name('v1.admin.subscriptions.')
    ->middleware(['auth:sanctum', 'check.role:admin'])
    ->group(function () {
        // Get all subscriptions
        Route::get('/', 'index')->name('index');

        // Assign subscriber to coach and/or dietitian
        Route::post('/assign', 'assignSubscriber')->name('assign');

        // Get subscription details
        Route::get('/{id}', 'show')->name('show');

        // Update subscription
        Route::put('/{id}', 'update')->name('update');

        // Delete subscription
        Route::delete('/{id}', 'destroy')->name('destroy');

        // Get available coaches for assignment
        Route::get('/coaches/list', 'getCoaches')->name('coaches.list');

        // Get available dietitians for assignment
        Route::get('/dietitians/list', 'getDietitians')->name('dietitians.list');

        // Get available users for assignment
        Route::get('/users/list', 'getUsers')->name('users.list');

        Route::post('/change-status/{id}' , 'changeStatus')->name('change.state');
    });
