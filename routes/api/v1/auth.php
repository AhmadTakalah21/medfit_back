<?php

use App\Http\Controllers\Api\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::controller(AuthController::class)
    ->prefix('/v1/auth')
    ->name('v1.auth.')
    ->group(function () {
        Route::post('/register', 'register');
        Route::post('/login', 'Login');
        Route::post('/logout', 'logout')->middleware('auth:sanctum');
        Route::get('/roles', 'roles')->middleware(['auth:sanctum']);
    });
Route::controller(AuthController::class)
    ->prefix('/v1/auth/password')
    ->name('v1.auth.password.')
    ->group(function () {
        Route::post('/forgot', 'sendResetCode')->name('forgot');
        Route::post('/verify', 'verifyResetCode')->name('verify'); // يتحقق من الكود
        Route::post('/reset', 'resetPassword')->name('reset'); // يغير كلمة المرور
    });
