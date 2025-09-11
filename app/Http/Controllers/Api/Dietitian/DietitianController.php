<?php

namespace App\Http\Controllers\Api\Dietitian;

use Illuminate\Http\Request;
use App\Services\FirebaseService;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Services\SubscriptionService;
use App\Http\Requests\AddPointsRequest;
use App\Http\Resources\SubscriptionResource;
use App\Http\Resources\SubscriberHistoryResource;
use App\Http\Requests\Dietitian\UpdateSubscriberRequest;

class DietitianController extends Controller
{
    public FirebaseService $firebase;

    public function __construct(protected SubscriptionService $subscriptionService, FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    /**
     * Get all subscribers assigned to the authenticated dietitian
     */
    public function getSubscribers(Request $request)
    {
        $dietitianId = auth('sanctum')->id();
        $perPage = $request->get('per_page', 15);
        $page = $request->get('page');

        $subscribers = $this->subscriptionService->getSubscribersByDietitian($dietitianId, $page, $perPage);

        return $this->paginateSuccessResponse(
            __('messages.subscribers_retrieved'),
            UserResource::collection($subscribers)
        );
    }

    /**
     * Get detailed information about a specific subscriber
     */
    public function getSubscriberDetails(int $subscriberId)
    {
        $dietitianId = auth('sanctum')->id();

        $subscription = $this->subscriptionService->getSubscriberDetails($subscriberId, $dietitianId);

        return $this->dataSuccessResponse(__('messages.subscriber_details_retrieved'), new SubscriptionResource($subscription));
    }

    /**
     * Update subscriber information (weight, height, etc.)
     */
    public function updateSubscriber(UpdateSubscriberRequest $request, int $subscriberId)
    {
        $dietitianId = auth('sanctum')->id();

        // Verify the subscription belongs to this dietitian
        $subscription = $this->subscriptionService->getSubscriberDetails($subscriberId, $dietitianId);

        $user = $subscription->user;
        // if ($user->fcm_token != null) {
        //     $this->firebase->sendToToken(
        //         $user->fcm_token,
        //         'تم تعديل معلوماتك ',
        //         'قام طبيب التغذية بتعديل معلوماتك'
        //     );
        // }
        $data = $request->validated();
        $updatedUser = $this->subscriptionService->updateSubscriberInformation($subscription->user_id, $data);

        return $this->dataSuccessResponse(__('messages.subscriber_updated_successfully'), new UserResource($updatedUser));
    }

    /**
     * Get subscriber history (all information records and level changes)
     */
    public function getSubscriberHistory(int $subscriberId)
    {
        $dietitianId = auth('sanctum')->id();

        // Verify the subscription belongs to this dietitian
        $subscription = $this->subscriptionService->getSubscriberDetails($subscriberId, $dietitianId);

        $subscriberHistory = $this->subscriptionService->getSubscriberHistory($subscriberId);

        return $this->dataSuccessResponse(__('messages.subscriber_history_retrieved'), new SubscriberHistoryResource($subscriberHistory));
    }

    public function addPoints(AddPointsRequest $request)
    {
        $dietitianId = auth('sanctum')->id();

        $this->subscriptionService->addPoints($request->validated(), $dietitianId);

        return $this->dataSuccessResponse(__('messages.points_added_successfully'), null);
    }
}
