<?php

use App\Http\Controllers\Api\Admin\UserController;
use App\Http\Controllers\Api\Coach\CoachController;
use Illuminate\Support\Facades\Route;

Route::controller(UserController::class)
    ->prefix('v1/admin/users')
    ->name('v1.admin.users.')
    ->middleware('auth:sanctum')
    ->group(function () {
        Route::get('/customers', 'index')->name('index');
        Route::get('/customers/{userId}', 'getSubscribersForUser')->name('getSubscribersForUser');
        //        Route::put('/customers/{customer}', 'updateUser')->name('update');
        Route::post('/', 'store')->name('store');
        Route::get('/{id}', 'show')->name('show');
        Route::put('/{user}', 'update')->name('update');
        Route::delete('/{user}', 'destroy')->name('destroy');
    });

Route::controller(CoachController::class)
    ->prefix('v1/admin')
    ->name('v1.admin.')
    ->middleware('auth:sanctum')
    ->group(function () {
        Route::post('/points/add', 'addPoints')->name('points.add');
    });
