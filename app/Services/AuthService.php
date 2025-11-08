<?php

namespace App\Services;

use Exception;
use App\Models\Code;
use App\Models\User;
use App\Models\CodeUser;
use App\Enums\CodeStatusEnum;
use App\Enums\UserStatusEnum;
use App\Traits\ResponseTrait;
use App\Enums\CodeUserStatusEnum;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\AuthenticationException;

use Illuminate\Validation\ValidationException;
use App\Exceptions\IncorrectUsernameOrPasswordException;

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
        throw new IncorrectUsernameOrPasswordException(__('messages.wrong_email_or_password'));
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
