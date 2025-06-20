<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserRequest as UserStoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Services\UserService;

class UserController extends Controller
{
    public function __construct(private UserService $userService) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = $this->userService->all(request()->input('per_page', 20));
        $data = UserResource::collection($users);
        return $this->successResponse($data, 'found Successfully', 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserStoreUserRequest $request)
    {
        $data = $request->validated();
        $admin = $this->userService->create($data);
        $data = UserResource::make($admin);
        return $this->successResponse($data, "Successfully", 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = $this->userService->show($id);
        $data = UserResource::make($user);
        return $this->successResponse($data, "Found Successfully", 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, string $id)
    {
        $data = $request->validated();
        $user = $this->userService->update($id, $data);
        $data = UserResource::make($user);
        return $this->successResponse($data, "Updated Successfully", 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $delete = $this->userService->destroy($id);
        if ($delete == 0)
            return $this->messageErrorResponse("An error occurred in the operation", 400);
        return $this->messageSuccessResponse("Deleted Successfully", 200);
    }
}
