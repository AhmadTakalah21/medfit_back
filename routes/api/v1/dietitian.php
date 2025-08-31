<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Api\Dietitian\MealController;
use App\Http\Controllers\Api\Admin\NotificationController;
use App\Http\Controllers\Api\Dietitian\MealPlanController;
use App\Http\Controllers\Api\Dietitian\DietitianController;
use App\Http\Controllers\Api\Dietitian\IngredientController;

Route::controller(DietitianController::class)
    ->prefix('/v1/dietitian')
    ->name('v1.dietitian.')
    ->middleware(['auth:sanctum', 'check.role:dietitian'])
    ->group(function () {
        // Get all subscribers assigned to the dietitian
        Route::get('/users/customers', 'getSubscribers')->name('subscribers.index');

        // Get detailed information about a specific subscriber
        Route::get('/subscribers/{subscriberId}', 'getSubscriberDetails')->name('subscribers.show');

        // Update subscriber information (weight, height, etc.)
        Route::put('/subscribers/{subscriberId}', 'updateSubscriber')->name('subscribers.update');

        // Get subscriber history (all information records and level changes)
        Route::get('/subscribers/{subscriberId}/history', 'getSubscriberHistory')->name('subscribers.history');

        // Add points to subscribers
        Route::post('/points/add', 'addPoints')->name('points.add');
    });




Route::controller(NotificationController::class)
    ->prefix('/v1/dietitian/notifications')
    ->name('v1.dietitian.notifications.')
    ->middleware(['auth:sanctum', 'check.role:dietitian'])
    ->group(function () {
        Route::post('/send', 'sendToSubscribers')->name('send');
        Route::get('/', 'getForDietitian')->name('get');
    });


Route::controller(IngredientController::class)
    ->prefix('/v1/dietitian/ingredients')
    ->name('v1.dietitian.ingredients.')
    ->middleware(['auth:sanctum', 'check.role:dietitian'])
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/{id}', 'show')->name('show');
        Route::put('/{id}', 'update')->name('update');
        Route::delete('/{id}', 'destroy')->name('destroy');
    });




Route::controller(MealController::class)
    ->prefix('/v1/dietitian/meals')
    ->name('v1.dietitian.meals.')
    ->middleware(['auth:sanctum', 'check.role:dietitian'])
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/{meal}', 'show')->name('show');
        Route::put('/{meal}', 'update')->name('update');
        Route::delete('/{meal}', 'destroy')->name('destroy');
    });


Route::controller(MealPlanController::class)
    ->prefix('/v1/dietitian/meal-plans')
    ->name('v1.dietitian.meal-plans.')
    ->middleware(['auth:sanctum', 'check.role:dietitian'])
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/{mealPlan}', 'show')->name('show');
        Route::put('/{mealPlan}', 'update')->name('update');
        Route::delete('/{mealPlan}', 'destroy')->name('destroy');
        Route::post('/assign', 'assign')->name('assign');
    });


Route::controller(ReportController::class)
    ->prefix('/v1/dietitian/subscriptions/evaluate')
    ->name('v1.dietitian.subscriptions.evaluate')
    ->middleware(['auth:sanctum', 'check.role:dietitian'])
    ->group(function () {
        Route::get('/', 'index')->name('evaluate.index');
        Route::post('/{id}', 'store')->name('evaluate.store');
    });
