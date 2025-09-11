<?php

namespace App\Http\Controllers\Api\User;

use App\Enums\UserStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserInformationRequest;
use App\Http\Requests\User\StoreUserUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\ExercisePlanResource;
use App\Http\Resources\MealPlanResource;
use App\Http\Resources\UserResource;
use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(protected UserService $userService) {}

    public function addInformation(StoreUserInformationRequest $request)
    {
        $user = user();
        $user->gender = $request['gender'];
        $user->birthday = $request['birthday'];
        $user->save();

        $user->information()->create($request->validated());
        // if(){

        $this->userService->sendNotificaionToAdmins($user);
        // }
        return $this->dataSuccessResponse(
            __('messages.done'),
            new UserResource($user->load('information'))
        );
    }

    public function show()
    {
        $user = user();
        $user->load('information');
        return $this->dataSuccessResponse(
            __('messages.done'),
            new UserResource($user)
        );
    }

    public function update(UpdateUserRequest $request)
    {
        $user = $this->userService->updateMyProfile($request->validated());
        return $this->dataSuccessResponse(
            __('messages.done'),
            new UserResource($user)
        );
    }

    public function myMealPlans(Request $request)
    {
        $user = user();

        // Load meal plans with all related data
        $mealPlans = $user->mealPlans()
            ->with([
                'mealPlanDays.meals.ingredients',
                'mealPlanDays.meals.mealIngredients.ingredient',
                'dietitian'
            ])
            ->paginate($request->per_page);

        return $this->paginateSuccessResponse(
            __('messages.done'),
            MealPlanResource::collection($mealPlans)
        );
    }

    public function myExercisePlans(Request $request)
    {
        $user = user();

        // Load exercise plans with all related data
        $exercisePlans = $user->exercisePlans()
            ->with([
                'exercisePlanDays.exercises',
                'coach'
            ])
            ->paginate($request->per_page);

        return $this->paginateSuccessResponse(
            __('messages.done'),
            ExercisePlanResource::collection($exercisePlans)
        );
    }
}
