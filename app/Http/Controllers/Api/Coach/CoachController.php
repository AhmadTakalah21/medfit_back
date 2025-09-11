<?php

namespace App\Http\Controllers\Api\Coach;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddPointsRequest;
use App\Http\Requests\Dietitian\UpdateSubscriberRequest;
use App\Http\Resources\SubscriberHistoryResource;
use App\Http\Resources\UserResource;
use App\Services\FirebaseService;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CoachController extends Controller
{
    public FirebaseService $firebase;
    public function __construct(protected SubscriptionService $subscriptionService, FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }
    public function getSubscribers(Request $request)
    {
        $coachId = auth('sanctum')->id();
        $perPage = $request->get('per_page', 15);

        $subscribers = $this->subscriptionService->getSubscribersByCoach($coachId, $perPage);

        return $this->paginateSuccessResponse(
            __('messages.subscribers_retrieved'),
            UserResource::collection($subscribers)
        );
    }

    public function getSubscriberDetails(int $subscriberId)
    {
        $coachId = auth('sanctum')->id();
        $subscriber = $this->subscriptionService->getSubscriberDetails($subscriberId, $coachId);

        return $this->dataSuccessResponse(
            __('messages.subscriber_retrieved'),
            new UserResource($subscriber)
        );
    }

    public function updateSubscriber(UpdateSubscriberRequest $request, int $subscriberId)
    {
        $coachId = auth('sanctum')->id();

        // Verify the subscription belongs to this dietitian
        $subscription = $this->subscriptionService->getSubscriberDetails($subscriberId, $coachId);

        $user = $subscription->user;
        Log::info(['user123' => $user]);
        if ($user->fcm_token != null) {
            $this->firebase->sendToToken(
                $user->fcm_token,
                'تم تعديل معلوماتك ',
                'قام المدرب بتعديل معلوماتك'
            );
        }
        $data = $request->validated();
        $updatedUser = $this->subscriptionService->updateSubscriberInformation($subscription->user_id, $data);

        return $this->dataSuccessResponse(__('messages.subscriber_updated_successfully'), new UserResource($updatedUser));
    }


    public function getSubscriberHistory(int $subscriberId)
    {
        $coachId = auth('sanctum')->id();

        // First verify the subscription belongs to this coach
        $subscription = $this->subscriptionService->getSubscriberDetails($subscriberId, $coachId);

        // Then get the subscriber history
        $subscriber = $this->subscriptionService->getSubscriberHistory($subscriberId);

        return $this->dataSuccessResponse(
            __('messages.subscriber_history_retrieved'),
            new SubscriberHistoryResource($subscriber)
        );
    }

    public function addPoints(AddPointsRequest $request)
    {
        $coachId = auth('sanctum')->id();

        $this->subscriptionService->addPoints($request->validated(), $coachId);

        return $this->dataSuccessResponse(__('messages.points_added_successfully'), null);
    }
}
