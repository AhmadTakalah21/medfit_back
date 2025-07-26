<?php

namespace App\Http\Controllers\Api\Coach;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExercisePlan\StoreExercisePlanRequest;
use App\Http\Requests\ExercisePlan\UpdateExercisePlanRequest;
use App\Http\Requests\User\AssignExercisePlansRequest;
use App\Http\Resources\ExercisePlanResource;
use App\Models\ExercisePlan;
use App\Services\ExercisePlanService;
use Illuminate\Http\Request;

class ExercisePlanController extends Controller
{
    protected ExercisePlanService $exercisePlanService;

    public function __construct(ExercisePlanService $exercisePlanService)
    {
        $this->exercisePlanService = $exercisePlanService;
    }

    public function index(Request $request)
    {
        $plans = $this->exercisePlanService->list($request->all());
        $plans = ExercisePlanResource::collection($plans);
        return $this->paginateSuccessResponse(__('messages.done'), $plans);
    }

    public function store(StoreExercisePlanRequest $request)
    {
        $plan = $this->exercisePlanService->create($request->validated());
        return $this->dataSuccessResponse(
            __('messages.created'),
            new ExercisePlanResource($plan)
        );
    }

    public function show(ExercisePlan $exercisePlan)
    {
        $plan = $this->exercisePlanService->find($exercisePlan->id);
        return $this->dataSuccessResponse(
            __('messages.done'),
            new ExercisePlanResource($plan)
        );
    }

    public function update(UpdateExercisePlanRequest $request, ExercisePlan $exercisePlan)
    {
        $plan = $this->exercisePlanService->update($exercisePlan, $request->validated());
        return $this->dataSuccessResponse(
            __('messages.updated'),
            new ExercisePlanResource($plan)
        );
    }

    public function destroy(ExercisePlan $exercisePlan)
    {
        $this->exercisePlanService->delete($exercisePlan);
        return $this->successResponse(__('messages.deleted'));
    }

    public function assign(AssignExercisePlansRequest $request)
    {
        $userIds = $request->users;
        $planId = $request->plan_id;
        foreach ($userIds as $userId) {
            $user = \App\Models\User::find($userId);
            if ($user) {
                $user->exercisePlans()->syncWithoutDetaching([$planId]);
            }
        }
        return $this->successResponse(__('messages.updated'));
    }
} 