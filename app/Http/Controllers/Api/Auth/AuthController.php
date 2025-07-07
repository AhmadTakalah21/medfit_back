<?php

namespace App\Http\Controllers\Api\Auth;

use App\Enums\UserStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\LoginResource;
use App\Http\Resources\RoleResource;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use App\Services\UserService;

class AuthController extends Controller
{
    public function __construct(private AuthService $authService, private UserService $userService) {}

    public function logout()
    {
        $user = auth('sanctum')->user();
        $this->authService->logout($user);
        return $this->successResponse('logout successfully', 200);
    }

    public function Login(LoginRequest $request)
    {
        $data = $request->validated();
        $user = $this->userService->showByEmail($request->email);
        $actor = $this->authService->login($user, $data);
        $data = LoginResource::make($actor);
        return $this->dataSuccessResponse('Login Successfully', $data);
    }

    public function register(RegisterRequest $request)
    {
        $data = $request->validated();
        $data['role'] = 'user';
        $data['status'] = UserStatusEnum::PENDING->value;
        $user = $this->authService->register($data);

        $this->userService->sendNotificaionToAdmins($user);

        forgetCacheByPrefix('admin.users');
        return $this->dataSuccessResponse(__('messages.user_registred'), new LoginResource($user));
    }


    public function roles()
    {
        $roles = $this->authService->roles();
        $data = RoleResource::collection($roles);
        return $this->dataSuccessResponse('Login Successfully', $roles);
    }
}
