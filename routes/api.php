<?php

use App\Http\Controllers\Api\Admin\AdvertisementController;
use App\Http\Controllers\Api\Admin\CodeController;
use App\Http\Controllers\Api\Admin\DepartmentController;
use App\Http\Controllers\Api\Admin\LevelController;
use App\Http\Controllers\Api\Admin\OfferController;
use App\Http\Controllers\Api\Admin\OrderController;
use App\Http\Controllers\Api\Admin\PointController;
use App\Http\Controllers\Api\Admin\StoreController;
use App\Http\Controllers\Api\Admin\UserController;
use App\Http\Controllers\Api\Auth\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

require __DIR__ . '/api/v1/users/users.php';
require __DIR__ . '/api/v1/users/advertisements.php';

require __DIR__ . '/api/v1/admin/codes.php';
require __DIR__ . '/api/v1/admin/users.php';
require __DIR__ . '/api/v1/admin/advertisements.php';

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'Login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('/roles', [AuthController::class, 'roles'])->middleware(['auth:sanctum']);

Route::group(['middleware' => ['auth:sanctum', 'role:admin']], function () {
    Route::apiResource('user', UserController::class);
    Route::apiResource('item', StoreController::class)->except(['update']);
    Route::post('item/{id}', [StoreController::class, 'update']);
    // Route::apiResource('advertisement', AdvertisementController::class);
    Route::apiResource('department ', DepartmentController::class);
    Route::apiResource('level', LevelController::class);
    Route::apiResource('code', CodeController::class);
    Route::apiResource('order', OrderController::class);
    Route::get('/user-point/{id}', [PointController::class, 'showUserPoint'])->middleware(['auth:sanctum']);
    Route::apiResource('offer', OfferController::class);

    // Route::apiResource('notification', DurationController::class);
    // Route::apiResource('content', PaymentController::class)->except('destroy');
});
