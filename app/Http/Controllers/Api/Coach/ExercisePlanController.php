<?php

namespace App\Http\Controllers\Api\Coach;

use App\Models\ExercisePlan;
use Illuminate\Http\Request;
use App\Services\FirebaseService;
use App\Http\Controllers\Controller;
use App\Services\ExercisePlanService;
use App\Http\Resources\ExercisePlanResource;
use App\Http\Requests\User\AssignExercisePlansRequest;
use App\Http\Requests\ExercisePlan\StoreExercisePlanRequest;
use App\Http\Requests\ExercisePlan\UpdateExercisePlanRequest;
use App\Models\Notification;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ExercisePlanController extends Controller
{
    protected ExercisePlanService $exercisePlanService;
    protected FirebaseService $firebaseService;
    public function __construct(
        ExercisePlanService $exercisePlanService,
        FirebaseService $firebaseService,
    ) {
        $this->exercisePlanService = $exercisePlanService;
        $this->firebaseService = $firebaseService;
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
        $authUser = Auth::user();
        $userIds = $request->users;
        $planId = $request->plan_id;
        foreach ($userIds as $userId) {
            $user = \App\Models\User::find($userId);
            if ($user->fcm_token != null) {
                $local = $user->locale ?? 'ar';
                // App::setLocale($local);
                // Log::info(['local22' => App::getLocale()]);
                $this->firebaseService->sendToToken(
                    $user->fcm_token,
                    trans('notifications.sports_program_assignment.title', [], $local),
                    trans('notifications.sports_program_assignment.body', [], $local)
                );
            }

            if ($user) {
                $user->exercisePlans()->syncWithoutDetaching([$planId]);
            }

            Notification::create([
                'title'       => 'New training program',
                'message'     => 'A new training program has been assigned to you.',
                // 'image_url'   => $notification->image_url,
                // 'data'        => $notification->data,
                'sender_id'   => user()->id,
                'receiver_id' => $user->id,
                'send_at'     => now()->format('H:i'), // نفس الوقت
                'is_sent'     => true,
            ]);
        }
        // App::setLocale(config('app.locale'));
        return $this->successResponse(__('messages.updated'));
    }
}
