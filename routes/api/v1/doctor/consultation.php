<?php

use App\Http\Controllers\Api\ConsultationController;
use Illuminate\Support\Facades\Route;

Route::controller(ConsultationController::class)
    ->prefix('/v1/doctor/consultations')
    ->name('v1.doctor.consultations.')
    ->middleware(['auth:sanctum', 'check.role:doctor'])
    ->group(function () {
        Route::get('/', 'index')->name('get');
        Route::post('/{id}', 'store')->name('store');
    });
