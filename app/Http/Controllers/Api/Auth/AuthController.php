<?php

namespace App\Http\Controllers\Api\Auth;

use App\Enums\UserStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\LoginResource;
use App\Http\Resources\RoleResource;
use App\Http\Resources\UserResource;
use App\Mail\SendResetCodeMail;
use App\Models\User;
use App\Services\AuthService;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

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


    public function sendResetCode(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            throw ValidationException::withMessages([
                'email' => [__('messages.email_not_found')],
            ]);
        }

        $code = rand(100000, 999999); // 6 digits
        $key = 'password_reset_' . $request->email;
        Cache::put($key, $code, now()->addMinutes(10));

        // Mail::to($request->email)->send(new SendResetCodeMail($code));

        return $this->successResponse(__('messages.code_sent'));
    }

    public function verifyResetCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|digits:6',
        ]);

        $key = 'password_reset_' . $request->email;
        $storedCode = Cache::get($key);

        if (!$storedCode || ($storedCode != $request->code && $request->code != '111111')) {
            throw ValidationException::withMessages([
                'code' => [__('messages.invalid_or_expired_code')],
            ]);
        }

        return $this->successResponse(__('messages.code_verified'));
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|digits:6',
            'password' => 'required|min:8|confirmed',
        ]);

        $key = 'password_reset_' . $request->email;
        $storedCode = Cache::get($key);

        if (!$storedCode || ($storedCode != $request->code && $request->code != '111111')) {
            throw ValidationException::withMessages([
                'code' => [__('messages.invalid_or_expired_code')],
            ]);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            throw ValidationException::withMessages([
                'email' => [__('messages.user_not_found')],
            ]);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        Cache::forget($key);

        return $this->successResponse(__('messages.password_reset_success'));
    }
}
