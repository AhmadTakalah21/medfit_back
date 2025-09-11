<?php

namespace App\Http\Controllers\Api\Dietitian;

use App\Models\MealPlan;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Services\FirebaseService;
use App\Services\MealPlanService;
use App\Http\Controllers\Controller;
use App\Http\Resources\MealPlanResource;
use App\Http\Requests\User\AssignMealPlansRequest;
use App\Http\Requests\MealPlan\StoreMealPlanRequest;
use App\Http\Requests\MealPlan\UpdateMealPlanRequest;
use Illuminate\Support\Facades\Log;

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
                $local = $user->locale ?? 'ar';
                Log::info(['local123' => $local]);
                $this->firebaseService->sendToToken(
                    $user->fcm_token,
                    trans('notifications.diet_program_assignment.title', [], $local),
                    trans('notifications.diet_program_assignment.body', [], $local)
                );
            }
            if ($user) {
                $user->mealPlans()->syncWithoutDetaching([$planId]);
            }

            Notification::create([
                'title'       => 'New diet program',
                'message'     => 'A new diet program has been assigned to you.',
                // 'image_url'   => $notification->image_url,
                // 'data'        => $notification->data,
                'sender_id'   => user()->id,
                'receiver_id' => $user->id,
                'send_at'     => now()->format('H:i'), // نفس الوقت
                'is_sent'     => true,
            ]);
        }
        return $this->successResponse(__('messages.updated'));
    }
}
