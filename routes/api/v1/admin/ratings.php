<?php

use App\Http\Controllers\RatingController;
use Illuminate\Support\Facades\Route;

Route::controller(RatingController::class)
    ->prefix('/v1/admin/ratings')
    ->name('v1.admin.ratings.')
    ->middleware(['auth:sanctum', 'check.role:admin'])
    ->group(function () {
        Route::get('/', 'index')->name('index');
    });
