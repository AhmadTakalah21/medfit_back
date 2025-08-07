<?php

namespace App\Services;

use App\Enums\CodeStatusEnum;
use App\Enums\CodeUserStatusEnum;
use App\Enums\UserStatusEnum;
use App\Models\Code;
use App\Models\CodeUser;
use App\Models\User;
use App\Traits\ResponseTrait;
use Exception;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

use Spatie\Permission\Models\Role;

class AuthService
{
    use ResponseTrait;

    public function logout($user)
    {
        $user->update(['fcm_token' => null]);
        $user->tokens()->delete();
    }

    public function login($user, $data)
    {
        //
        if ($user && Hash::check($data['password'], $user->password)) {
            // if ($user->roles->pluck('name')->contains('user')) {
            //     $now = now()->toDateTimeString();
            //     // Log::info('NOW: ' . $now);
            //     // Log::info('USER CREATED_AT: ' . DB::table('code_user')->where('user_id', $user->id)->value('created_at'));

            //     $hasValidCode = DB::table('code_user')
            //         ->join('codes', 'code_user.code_id', '=', 'codes.id')
            //         ->where('code_user.user_id', $user->id)
            //         ->where('code_user.status', CodeUserStatusEnum::ACTIVE->value)
            //         ->where('codes.status', CodeStatusEnum::ACTIVE->value)
            //         ->whereRaw('DATE_ADD(code_user.created_at, INTERVAL codes.validity_days DAY) > ?', [$now])
            //         ->exists();

            //     if (!$hasValidCode) {
            //         throw new Exception(__('validation.required', ['attribute' => 'Code']), 422);
            //     }
            //     if ($user->status == UserStatusEnum::INACTIVE->value) {
            //         throw new Exception(__('exception.user_invalid'));
            //     }
            // }
            $tokenResult = $user->createToken('auth_token');
            $token = $tokenResult->plainTextToken;
            $fcmToken = $data['fcm_token'] ?? null;
            if ($fcmToken != null) {
                $user->update([
                    'fcm_token' => $data['fcm_token'],
                ]);
            }
            $user['token'] = $token;
            return $user;
        }
        throw new AuthenticationException();
    }

    public function register($data)
    {
        $user = User::create($data);
        $user->assignRole('user');


        $tokenResult = $user->createToken('auth_token');
        $token = $tokenResult->plainTextToken;
        $user['token'] = $token;

        $code = Code::where('code', $data['code'])->first();
        // $user->codes()->attach($code->id, ['status' => CodeUserStatusEnum::ACTIVE->value]);
        CodeUser::create([
            'user_id' => $user->id,
            'code_id' => $code->id,
            'status' => CodeUserStatusEnum::ACTIVE->value,
            'created_at' => now(),
        ]);
        return $user;
    }

    public function roles()
    {
        $roles = Role::where('name', '!=', 'admin')->get();
        return $roles;
    }
}
