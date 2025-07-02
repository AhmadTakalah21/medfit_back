<?php

use App\Http\Controllers\Api\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::controller(UserController::class)
    ->prefix('v1/admin/users')
    ->name('v1.admin.users.')
    ->group(function () {
        Route::get('/customers', 'indexUser')->name('index');
        Route::put('/customers/{customer}', 'updateUser')->name('update');
        // Route::post('/', action: 'store')->name('store');
        // Route::get('/{id}', 'show')->name('show');
        // Route::put('/{id}', 'update')->name('update');
        // Route::delete('/{id}', 'destroy')->name('destroy');
    });
