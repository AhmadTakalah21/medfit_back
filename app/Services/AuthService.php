<?php

namespace App\Services;

use App\Models\User;
use App\Traits\ResponseTrait;
use Exception;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Hash;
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
        throw new AuthenticationException();
    }

    public function register($data)
    {
        $user = User::create($data);
        return $user;
    }

    public function roles()
    {
        $roles = Role::where('name', '!=', 'admin')->get();
        return $roles;
    }
}
