<?php

use App\Http\Controllers\Api\ConsultationController;
use Illuminate\Support\Facades\Route;

Route::controller(ConsultationController::class)
    ->prefix('/v1/psychologist/consultations')
    ->name('v1.psychologist.consultations.')
    ->middleware(['auth:sanctum', 'check.role:psychologist'])
    ->group(function () {
        Route::get('/', 'index')->name('get');
        Route::post('/{id}', 'store')->name('store');
    });
