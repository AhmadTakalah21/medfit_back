<?php

use App\Models\User;
use App\Services\CacheService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Auth\Authenticatable;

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

if (!function_exists('baseUrl')) {
    function baseUrl($path)
    {
        if (is_null($path)) {
            return null;
        }
        return env('APP_URL') . Storage::url($path);
    }
}

if (!function_exists('uploadToPublic')) {
    function uploadToPublic($file, $path)
    {
        return Storage::disk('public')->put($path, $file);
    }
}

if (!function_exists('moveFileFromPublic')) {
    function moveFileFromPublic($from, $to)
    {
        Storage::disk('public')->move($from, $to);
    }
}

if (!function_exists('pathFromPublic')) {
    function pathFromPublic($path)
    {
        return Storage::disk('public')->path($path);
    }
}

if (!function_exists('deleteFromPublic')) {
    function deleteFromPublic($path)
    {
        if ($path != null)
            return Storage::disk('public')->delete($path);
    }
}


if (!function_exists('fileExistsInPublic')) {
    function fileExistsInPublic($path)
    {
        return Storage::disk('public')->exists($path);
    }
}

if (!function_exists('upload_image')) {
    function upload_image($image, $folder = 'uploads')
    {
        $extention = $image->getClientOriginalExtension();
        $fileName = time() . '.' . $extention;
        $path = $image->storeAs($folder, $fileName, 'public');
        return $path;
    }
}

if (!function_exists('update_image')) {
    function update_image($oldPath, $newImage = null, $folder)
    {
        if (File::exists($oldPath)) {
            File::delete($oldPath);
        }
        return upload_image($newImage, $folder);
    }
}
