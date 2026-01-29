<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\Api\ConsultationController;

Route::controller(ConsultationController::class)
    ->prefix('v1/admin/consultations')
    ->name('v1.admin.consultations.')
    ->middleware(['auth:sanctum', 'check.role:admin'])
    ->group(function () {
        Route::get('/', 'index')->name('get');
        Route::get('/{id}', 'show')->name('show');
    });
