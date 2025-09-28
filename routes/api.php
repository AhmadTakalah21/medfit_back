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
use App\Http\Controllers\Api\Psychologist\PsychologistController;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\LocalizationController;
use App\Services\FirebaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/test-fcm', function (\Illuminate\Http\Request $request, FirebaseService $firebaseService) {
    $request->validate([
        'token' => 'required|string',
    ]);
    $firebaseService->sendToToken(
        token: $request->token,
        title: 'Test Notification',
        body: 'This is a test message from Laravel',
        image: null,
        data: [
            'custom_key' => 'custom_value'
        ]
    );

    return response()->json(['message' => 'Notification sent successfully']);
});

Route::get('/v1/check-version', function () {
    return response()->json([
        'is_v1' => false,
    ]);
});

Route::middleware(['auth:sanctum'])
    ->prefix('/v1')
    ->group(function () {
        Route::post('update_local', [LocalizationController::class, 'updateLocal']);
    });
// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

require __DIR__ . '/api/v1/users/users.php';
require __DIR__ . '/api/v1/users/advertisements.php';
require __DIR__ . '/api/v1/users/items.php';
require __DIR__ . '/api/v1/users/settings.php';

require __DIR__ . '/api/v1/admin/codes.php';
require __DIR__ . '/api/v1/admin/users.php';
require __DIR__ . '/api/v1/admin/subscriptions.php';
require __DIR__ . '/api/v1/dietitian.php';
require __DIR__ . '/api/v1/auth.php';
require __DIR__ . '/api/v1/admin/advertisements.php';
require __DIR__ . '/api/v1/admin/items.php';
require __DIR__ . '/api/v1/admin/settings.php';
require __DIR__ . '/api/v1/admin/notifications.php';
require __DIR__ . '/api/v1/admin/levels.php';
require __DIR__ . '/api/v1/coach/exercises.php';
require __DIR__ . '/api/v1/coach/users.php';
require __DIR__ . '/api/v1/users/levels.php';
require __DIR__ . '/api/v1/users/notifications.php';
require __DIR__ . '/api/v1/users/ratings.php';
require __DIR__ . '/api/v1/admin/ratings.php';
require __DIR__ . '/api/v1/admin/guidelines.php';
require __DIR__ . '/api/v1/users/guidelines.php';
require __DIR__ . '/api/v1/users/points.php';
require __DIR__ . '/api/v1/admin/statistics.php';
require __DIR__ . '/api/v1/users/subscriptions.php';


require __DIR__ . '/api/v1/doctor/users.php';
require __DIR__ . '/api/v1/doctor/notifications.php';
require __DIR__ . '/api/v1/coach/notifications.php';

require __DIR__ . '/api/v1/psychologist/notifications.php';
require __DIR__ . '/api/v1/psychologist/users.php';

require __DIR__ . '/api/v1/psychologist/consultation.php';
require __DIR__ . '/api/v1/doctor/consultation.php';

require __DIR__ . '/api/v1/admin/Reports.php';
require __DIR__ . '/api/v1/doctor/Reports.php';
require __DIR__ . '/api/v1/psychologist/Reports.php';
require __DIR__ . '/api/v1/coach/Reports.php';

require __DIR__ . '/api/v1/coach/exercises.php';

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

Route::post('/upload', function (Request $request) {
    $file = $request->file('file');
    $path = uploadToPublic($file, 'files');
    return response()->json(['message' => 'File uploaded successfully', 'path' => $path]);
});
