<?php

namespace App\Http\Controllers\Api\Admin;

use App\Enums\UserStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserRequest as UserStoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Requests\User\UpdateUserUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;
use App\Http\Requests\User\AssignMealPlansRequest;

class UserController extends Controller
{
    public function __construct(private UserService $userService) {}

    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     $users = $this->userService->all(request()->input('per_page', 20));
    //     $data = UserResource::collection($users);
    //     return $this->paginateSuccessResponse(__('messages.done'), $data);
    // }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserStoreUserRequest $request)
    {
        $data = $request->validated();
        $data['status'] = UserStatusEnum::ACTIVE->value;
        $user = $this->userService->create($data);
        $data = UserResource::make($user);
        forgetCacheByPrefix('admin.users');
        return $this->dataSuccessResponse(__('messages.created'), $data);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = $this->userService->show($id);
        $data = UserResource::make($user);
        return $this->dataSuccessResponse(__('messages.done'), $data);
    }

    /**
     * Update the specified resource in storage.
     */
    //    public function update(UpdateUserRequest $request, string $id)
    //    {
    //        $data = $request->validated();
    //        $user = $this->userService->update($id, $data);
    //        $data = UserResource::make($user);
    //        return $this->dataSuccessResponse(__('messages.updated'), $data);
    //    }
    public function update(UpdateUserUserRequest $request, User $user)
    {
        return $this->dataSuccessResponse(
            __('messages.updated'),
            new UserResource($this->userService->updateUser($user, $request->validated()))
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $delete = $this->userService->destroy($id);
        if ($delete == 0)
            return $this->errorResponse(__('messages.general_error'), '', 400);
        return $this->successResponse(__('messages.deleted'));
    }

    public function index(Request $request)
    {
        // $request->merge(['filter.role' => 'user']);

        return $this->paginateSuccessResponse(
            __('messages.done'),
            UserResource::collection($this->userService->getUsers($request->filter, $request))
        );
    }

    public function updateUser(UpdateUserUserRequest $request, User $user)
    {
        return $this->dataSuccessResponse(
            __('messages.updated'),
            new UserResource($this->userService->updateUser($user, $request->validated()))
        );
    }

    public function getSubscribersForUser(Request $request, string $userId)
    {
        $subscribers = $this->userService->getSubscribersForUser($userId, $request);
        return $this->paginateSuccessResponse(__('messages.done'), UserResource::collection($subscribers));
    }
}
