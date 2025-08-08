<?php

use App\Http\Controllers\Api\Admin\StatisticController;
use Illuminate\Support\Facades\Route;

Route::controller(StatisticController::class)
->prefix('/v1/admin/statistics')
->name('v1.admin.statistics.')
->middleware(['auth:sanctum', 'check.role:admin'])
->group(function () {
    Route::get('/', 'index')->name('index');
});