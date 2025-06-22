<?php

use App\Models\User;
use App\Services\CacheService;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Auth;

if (!function_exists('user')) {
    function user(): User|Authenticatable|null
    {
        return Auth::user();
    }
}
if (!function_exists('forgetCacheByPrefix')) {
    function forgetCacheByPrefix($prefix)
    {
        app(CacheService::class)->forgetByPrefix($prefix);
    }
}

if (!function_exists('exceptionResponse')) {
    function exceptionResponse($message, $code = 500)
    {
        return response()->json(['success' => false, 'message' => $message], $code);
    }
}
