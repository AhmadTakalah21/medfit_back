<?php

namespace App\Http\Controllers\Api\User;

use App\Enums\UserStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserInformationRequest;
use App\Http\Requests\User\StoreUserUserRequest;
use App\Http\Resources\UserResource;
use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(protected UserService $userService) {}

    public function store(StoreUserUserRequest $request)
    {
        $data = $request->validated();
        $data['role'] = 'user';
        $data['status'] = UserStatusEnum::PENDING->value;
        $user = $this->userService->handleCreate($data);

        forgetCacheByPrefix('admin.users');
        return $this->dataSuccessResponse(__('messages.user_registred'), new UserResource($user));
    }

    public function addInformation(StoreUserInformationRequest $request)
    {
        $user = user();
        $user->gender = $request->gender;
        $user->save();

        $user->information()->create($request->validated());

        return $this->dataSuccessResponse(
            __('messages.done'),
            new UserResource($user->load('information'))
        );
    }
    // public function show()
    // {
    //     // 
    // }
}
