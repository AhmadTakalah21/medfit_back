<?php

use App\Http\Controllers\Api\Admin\GuidelineController;
use Illuminate\Support\Facades\Route;

Route::controller(GuidelineController::class)
    ->prefix('/v1/users/guidelines')
    ->name('v1.users.guidelines.')
    ->middleware(['auth:sanctum', 'check.role:users'])
    ->group(function () {
        Route::get('/', 'indexUser')->name('index');
    });
