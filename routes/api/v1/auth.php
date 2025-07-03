<?php

use App\Http\Controllers\Api\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::controller(AuthController::class)
    ->prefix('/v1/users/auth')
    ->name('v1.auth.')
    ->group(function () {
        Route::post('/register', 'register');
        Route::post('/login', 'Login');
        Route::post('/logout', 'logout')->middleware('auth:sanctum');
        Route::get('/roles', 'roles')->middleware(['auth:sanctum']);
    });