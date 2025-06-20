<?php

namespace App\Http\Controllers\Api\Auth;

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
    public function __construct(private AuthService $authService, private UserService $userService)
    {
    }

    public function logout()
    {
        $user = auth('sanctum')->user();
        $this->authService->logout($user);
        return $this->messageSuccessResponse('logout successfully',200);
    }

    public function Login(LoginRequest $request)
    {
        $data = $request->validated();
        $user = $this->userService->showByEmail($request->email);
        $actor = $this->authService->login($user, $data);
        $data = LoginResource::make($actor);
        return $this->successResponse($data,'Login Successfully',200);
    }

    public function register(RegisterRequest $request)
    {
        $data = $request->validated();
        $user = $this->authService->register($data);
        $data = UserResource::make($user);
        return $this->successResponse($data,"Successfully",200);
    }

    
    public function roles()
    {
        $roles = $this->authService->roles();
        $data = RoleResource::collection($roles);
        return $this->successResponse($roles,'Login Successfully',200);
    }
}
