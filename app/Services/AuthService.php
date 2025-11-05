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
        $user->currentAccessToken()->delete();
    }

    public function login($user, $data): mixed
    {
        //
        if ($user && Hash::check($data['password'], $user->password)) {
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
        throw new Exception(__('messages.wrong_email_or_password'));
    }

    public function register($data)
    {
        $user = User::create($data);
        $user->assignRole('user');


        $tokenResult = $user->createToken('auth_token');
        $token = $tokenResult->plainTextToken;
        $user['token'] = $token;

        $code = Code::where('code', $data['code'])->first();
        $user->codes()->attach($code->id, ['status' => CodeUserStatusEnum::ACTIVE->value]);
        return $user;
    }

    public function roles()
    {
        $roles = Role::where('name', '!=', 'admin')->get();
        return $roles;
    }
}
