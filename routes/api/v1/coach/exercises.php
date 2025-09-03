<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Coach\ExerciseController;
use App\Http\Controllers\Api\Coach\ExercisePlanController;

Route::controller(ExerciseController::class)
    ->prefix('/v1/coach/exercises')
    ->name('v1.coach.exercises.')
    ->middleware(['auth:sanctum'])
    // ->middleware(['auth:sanctum', 'check.role:coach'])
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/{id}', 'show')->name('show');
        Route::put('/{exercise}', 'update')->name('update');
        Route::delete('/{exercise}', 'destroy')->name('destroy');
    });

Route::controller(ExercisePlanController::class)
    ->prefix('/v1/coach/exercise-plans')
    ->name('v1.coach.exercise-plans.')
    ->middleware(['auth:sanctum'])
    // ->middleware(['auth:sanctum', 'check.role:coach'])
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/{id}', 'show')->name('show');
        Route::put('/{id}', 'update')->name('update');
        Route::delete('/{id}', 'destroy')->name('destroy');
        Route::post('/assign', 'assign')->name('assign');
    });
    