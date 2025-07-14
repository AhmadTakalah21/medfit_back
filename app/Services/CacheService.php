<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class CacheService
{
    public static function forgetByPrefix(string $prefix)
    {
        $prefix = 'laravel_cache_' . $prefix;
        DB::table('cache')
            ->where('key', 'like', "$prefix%")
            ->delete();
    }
}
