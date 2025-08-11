<?php

use App\Http\Controllers\Api\User\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::controller(SubscriptionController::class)
    ->prefix('/v1/users/subscriptions')
    ->name('v1.users.subscriptions.')
    ->middleware(['auth:sanctum', 'check.role:user', 'valid.code'])
    ->group(function () {
        Route::get('/', 'index')->name('index');
    });
