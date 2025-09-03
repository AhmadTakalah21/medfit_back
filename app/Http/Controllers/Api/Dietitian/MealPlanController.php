<?php

namespace App\Http\Controllers\Api\Dietitian;

use App\Http\Controllers\Controller;
use App\Http\Requests\MealPlan\StoreMealPlanRequest;
use App\Http\Requests\MealPlan\UpdateMealPlanRequest;
use App\Http\Requests\User\AssignMealPlansRequest;
use App\Http\Resources\MealPlanResource;
use App\Models\MealPlan;
use App\Services\FirebaseService;
use App\Services\MealPlanService;
use Illuminate\Http\Request;

class MealPlanController extends Controller
{
    protected MealPlanService $mealPlanService;
    protected FirebaseService $firebaseService;
    public function __construct(
        MealPlanService $mealPlanService,
        FirebaseService $firebaseService,
    ) {
        $this->mealPlanService = $mealPlanService;
        $this->firebaseService = $firebaseService;
    }

    public function index(Request $request)
    {
        $plans = $this->mealPlanService->list($request->all());
        $plans = MealPlanResource::collection($plans);
        return $this->paginateSuccessResponse(__('messages.done'), $plans);
    }

    public function store(StoreMealPlanRequest $request)
    {
        $plan = $this->mealPlanService->create($request->validated());
        return $this->dataSuccessResponse(
            __('messages.created'),
            new MealPlanResource($plan)
        );
    }

    public function show(MealPlan $mealPlan)
    {
        $plan = $this->mealPlanService->find($mealPlan->id);
        return $this->dataSuccessResponse(
            __('messages.done'),
            new MealPlanResource($plan)
        );
    }

    public function update(UpdateMealPlanRequest $request, MealPlan $mealPlan)
    {
        $plan = $this->mealPlanService->update($mealPlan, $request->validated());
        return $this->dataSuccessResponse(
            __('messages.updated'),
            new MealPlanResource($plan)
        );
    }

    public function destroy(MealPlan $mealPlan)
    {
        $this->mealPlanService->delete($mealPlan);
        return $this->successResponse(__('messages.deleted'));
    }


    public function assign(AssignMealPlansRequest $request)
    {
        $userIds = $request->users;
        $planId = $request->plan_id;
        foreach ($userIds as $userId) {
            $user = \App\Models\User::find($userId);
            if ($user->fcm_token != null) {
                $this->firebaseService->sendToToken(
                    $user->fcm_token,
                    'اشعار جديد',
                    'تم اسناد برنامج غذائي جديد اليك'
                );
            }
            if ($user) {
                $user->mealPlans()->syncWithoutDetaching([$planId]);
            }
        }
        return $this->successResponse(__('messages.updated'));
    }
}
