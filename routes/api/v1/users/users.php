<?php

use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\User\UserController;
use Illuminate\Support\Facades\Route;

Route::controller(UserController::class)
    ->prefix('v1/users')
    ->name('v1.users.')
    // ->middleware('auth:sanctum')
    ->group(function () {
        Route::middleware(['auth:sanctum', 'valid.code'])->group(function () {
            Route::post('/information', 'addInformation')->name('addInformation');
            Route::get('/', 'show')->name('show');
            Route::get('/meal-plans', 'myMealPlans')->name('myMealPlans');
            Route::get('/exercise-plans', 'myExercisePlans')->name('myExercisePlans');
            Route::put('/', 'update')->name('/user.update');
        });
    });

Route::post('/v1/users', [AuthController::class, 'register'])->name('user.register');
