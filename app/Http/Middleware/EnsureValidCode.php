<?php

namespace App\Http\Middleware;

use App\Enums\CodeStatusEnum;
use App\Enums\CodeUserStatusEnum;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class EnsureValidCode
{

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // إذا لم يكن المستخدم موجوداً أو ليس لديه دور user، مرر الطلب
        if (!$user || !$user->roles->pluck('name')->contains('user')) {
            return $next($request);
        }

        $now = now()->toDateTimeString();

        $hasValidCode = DB::table('code_user')
            ->join('codes', 'code_user.code_id', '=', 'codes.id')
            ->where('code_user.user_id', $user->id)
            ->where('code_user.status', CodeUserStatusEnum::ACTIVE->value)
            ->where('codes.status', CodeStatusEnum::ACTIVE->value)
            ->whereRaw('DATE_ADD(code_user.created_at, INTERVAL codes.validity_days DAY) > ?', [$now])
            ->exists();

        if (!$hasValidCode) {
            return response()->json([
                'message' => __('exception.code_expired'),
            ], 403);
        }

        return $next($request);
    }
}
