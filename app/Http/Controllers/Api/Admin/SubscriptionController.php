<?php

namespace App\Http\Controllers\Api\Admin;

use App\Enums\UserStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AssignSubscriberRequest;
use App\Http\Requests\Admin\ChangeSubscriptionStatus;
use App\Http\Resources\SubscriptionResource;
use App\Models\Subscription;
use App\Models\User;
use App\Services\FirebaseService;
use App\Services\NotificationService;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SubscriptionController extends Controller
{
    public function __construct(
        protected SubscriptionService $subscriptionService,
        // protected FirebaseService $firebaseService,
    ) {}

    /**
     * Get all subscriptions with pagination
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 15);

        $subscriptions = Subscription::with(['user.information', 'coach', 'dietitian'])
            ->latest()
            ->paginate($perPage);

        return $this->paginateSuccessResponse(
            __('messages.subscriptions_retrieved'),
            SubscriptionResource::collection($subscriptions)
        );
    }

    /**
     * Assign a subscriber to coach and/or dietitian
     */
    public function assignSubscriber(AssignSubscriberRequest $request)
    {
        $data = $request->validated();

        // Check if user exists and has user role

        DB::beginTransaction();
        try {
            foreach ($data['user_id'] as $userId) {
                $user = User::role('user')->find($userId);
                if (!$user) {
                    return $this->errorResponse(__('messages.user_not_found'), null, 404);
                }

                $user->level_id = $data['level_id'];
                $user->status = UserStatusEnum::ACTIVE->value;
                $user->save();
oc
                // Check if coach exists and has coach role (if provided)
                if (isset($data['coach_id'])) {
                    $coach = User::role('coach')->find($data['coach_id']);
                    if (!$coach) {
                        return $this->errorResponse(__('messages.coach_not_found'), null, 404);
                    }
                }

                // Check if dietitian exists and has dietitian role (if provided)
                if (isset($data['dietitian_id'])) {
                    $dietitian = User::role('dietitian')->find($data['dietitian_id']);
                    if (!$dietitian) {
                        return $this->errorResponse(__('messages.dietitian_not_found'), null, 404);
                    }
                }

                // Check if doctor exists and has doctor role (if provided)
                if (isset($data['doctor_id'])) {
                    $doctor = User::role('doctor')->find($data['doctor_id']);
                    if (!$doctor) {
                        return $this->errorResponse(__('messages.doctor_not_found'), null, 404);
                    }
                }

                if (isset($data['psychologist_id'])) {
                    $psychologist = User::role('psychologist')->find($data['psychologist_id']);
                    if (!$psychologist) {
                        return $this->errorResponse(__('messages.psychologist_not_found'), null, 404);
                    }
                }

                // Check if subscription already exists for this user
                $existingSubscription = Subscription::where('user_id', $data['user_id'])->first();

                // if ($user->fcm_token != null) {
                //     $this->firebaseService->sendToToken(
                //         token: $user->fcm_token,
                //         title: 'اشعار جديد',
                //         body: "تم فرزك الى موظف جديد",
                //     );
                // }

                if ($existingSubscription) {
                    // Update existing subscription
                    $existingSubscription->update([
                        'coach_id'     => $data['coach_id']     ?? $existingSubscription->coach_id,
                        'dietitian_id' => $data['dietitian_id'] ?? $existingSubscription->dietitian_id,
                        'doctor_id'    => $data['doctor_id']    ?? $existingSubscription->doctor_id,
                        'psychologist_id' => $data['psychologist_id'] ?? $existingSubscription->psychologist_id,
                        'status'       => $data['status']       ?? $existingSubscription->status,
                    ]);
                    $subscription = $existingSubscription->fresh(['user.information', 'coach', 'dietitian', 'doctor', 'psychologist']);
                } else {
                    // Create new subscription
                    $subscription = Subscription::create([
                        'user_id'      => $data['user_id'],
                        'coach_id'     => $data['coach_id']     ?? null,
                        'dietitian_id' => $data['dietitian_id'] ?? null,
                        'doctor_id'    => $data['doctor_id']    ?? null,
                        'psychologist_id' => $data['psychologist_id'] ?? null,
                        'status'       => $data['status']       ?? 1, // Default to active
                    ]);

                    $this->sendNotifications($request, $user);
                }

                $subscription->load(['user.information', 'coach', 'dietitian', 'doctor', 'psychologist']);
                DB::commit();
                return $this->dataSuccessResponse(
                    __('messages.subscription_assigned_successfully'),
                    new SubscriptionResource($subscription)
                );
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse($e->getMessage(), null, 500);
        }
    }


    /**
     * Get subscription details
     */
    public function show(int $id)
    {
        $subscription = Subscription::with(['user.information', 'coach', 'dietitian', 'psychologist'])
            ->findOrFail($id);

        return $this->dataSuccessResponse(
            __('messages.subscription_details_retrieved'),
            new SubscriptionResource($subscription)
        );
    }

    /**
     * Update subscription
     */
    public function update(AssignSubscriberRequest $request, int $id)
    {
        $subscription = Subscription::findOrFail($id);
        $data = $request->validated();

        // Check if coach exists and has coach role (if provided)
        if (isset($data['coach_id'])) {
            $coach = User::role('coach')->find($data['coach_id']);
            if (!$coach) {
                return $this->errorResponse(__('messages.coach_not_found'), null, 404);
            }
        }

        // Check if dietitian exists and has dietitian role (if provided)
        if (isset($data['dietitian_id'])) {
            $dietitian = User::role('dietitian')->find($data['dietitian_id']);
            if (!$dietitian) {
                return $this->errorResponse(__('messages.dietitian_not_found'), null, 404);
            }
        }

        if (isset($data['psochologist_id'])) {
            $dietitian = User::role('psochologist')->find($data['psochologist_id']);
            if (!$dietitian) {
                return $this->errorResponse(__('messages.psochologist_not_found'), null, 404);
            }
        }

        $subscription->update([
            'coach_id' => $data['coach_id'] ?? null,
            'dietitian_id' => $data['dietitian_id'] ?? null,
            'psochologist_id' => $data['psochologist_id'] ?? null,
            'status' => $data['status'] ?? $subscription->status,
        ]);

        $subscription->load(['user.information', 'coach', 'dietitian', 'psochologist']);

        return $this->dataSuccessResponse(
            __('messages.subscription_updated_successfully'),
            new SubscriptionResource($subscription)
        );
    }

    /**
     * Delete subscription
     */
    public function destroy(int $id)
    {
        $subscription = Subscription::findOrFail($id);
        $subscription->delete();

        return $this->successResponse(__('messages.subscription_deleted_successfully'));
    }

    /**
     * Get available coaches
     */
    public function getCoaches()
    {
        $coaches = User::role('coach')
            ->where('is_active', true)
            ->select('id', 'name', 'email', 'phone')
            ->get();

        return $this->dataSuccessResponse(
            __('messages.coaches_retrieved'),
            $coaches
        );
    }

    /**
     * Get available dietitians
     */
    public function getDietitians()
    {
        $dietitians = User::role('dietitian')
            ->where('is_active', true)
            ->select('id', 'name', 'email', 'phone')
            ->get();

        return $this->dataSuccessResponse(
            __('messages.dietitians_retrieved'),
            $dietitians
        );
    }

    public function getPsychologist()
    {
        $dietitians = User::role('psychologist')
            ->where('is_active', true)
            ->select('id', 'name', 'email', 'phone')
            ->get();

        return $this->dataSuccessResponse(
            __('messages.dietitians_retrieved'),
            $dietitians
        );
    }

    /**
     * Get available users (subscribers)
     */
    public function getUsers()
    {
        $users = User::role('user')
            ->where('is_active', true)
            ->select('id', 'name', 'email', 'phone')
            ->get();

        return $this->dataSuccessResponse(
            __('messages.users_retrieved'),
            $users
        );
    }

    public function sendNotifications($request, User $user)
    {

        $notificationData = [
            'title' => 'New Client Assigned"',
            'message' => "You are now assigned to {$user->name}.",
            'imageUrl' => null,
            'data' => [],
        ];


        $recipientIds = array_filter([
            $request->coach_id,
            $request->dietitian_id,
            $request->doctor_id,
            $request->psychologist_id,
        ], fn($id) => $id !== null);


        $users = User::whereIn('id', $recipientIds)->get();


        app(NotificationService::class)->dispatchNotifications($users, $notificationData);
    }

    public function changeStatus(ChangeSubscriptionStatus $request, $id)
    {
        $user = User::query()->findOrFail($id);

        $user->update([
            'status' => $request->status,
        ]);

        return $user->fresh(['subscription']);
    }
}
