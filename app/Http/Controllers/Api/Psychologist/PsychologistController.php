<?php

namespace App\Http\Controllers\Api\Psychologist;

use Illuminate\Http\Request;
use App\Services\FirebaseService;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Services\SubscriptionService;
use App\Http\Requests\AddPointsRequest;
use App\Http\Resources\SubscriptionResource;
use App\Http\Resources\SubscriberHistoryResource;
use App\Http\Requests\Dietitian\UpdateSubscriberRequest;

class PsychologistController extends Controller
{
    public FirebaseService $firebase;

    public function __construct(protected SubscriptionService $subscriptionService,  FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    public function getSubscribers(Request $request)
    {
        $psychologistId = auth('sanctum')->id();
        $perPage = $request->get('per_page', 15);

        $subscribers = $this->subscriptionService->getSubscribersByPsychologist($psychologistId, $perPage);

        return $this->paginateSuccessResponse(
            __('messages.subscribers_retrieved'),
            UserResource::collection($subscribers)
        );
    }

    public function getSubscriberDetails(int $subscriberId)
    {
        $psychologistId = auth('sanctum')->id();
        $subscriber = $this->subscriptionService->getSubscriberDetails($subscriberId, $psychologistId);

        return $this->dataSuccessResponse(__('messages.subscriber_details_retrieved'), new SubscriptionResource($subscriber));
    }

    public function updateSubscriber(UpdateSubscriberRequest $request, int $subscriberId)
    {
        $psychologistId = auth('sanctum')->id();

        // Verify the subscription belongs to this dietitian
        $subscription = $this->subscriptionService->getSubscriberDetails($subscriberId, $psychologistId);

        $user = $subscription->user;
        // if ($user->fcm_token != null) {
        //     $this->firebase->sendToToken(
        //         $user->fcm_token,
        //         'تم تعديل معلوماتك ',
        //         'قام الطبيب النفسي بتعديل معلوماتك'
        //     );
        // }
        $data = $request->validated();
        $updatedUser = $this->subscriptionService->updateSubscriberInformation($subscription->user_id, $data);

        return $this->dataSuccessResponse(__('messages.subscriber_updated_successfully'), new UserResource($updatedUser));
    }

    public function getSubscriberHistory(int $subscriberId)
    {
        $psychologistId = auth('sanctum')->id();

        // First verify the subscription belongs to this coach
        $subscription = $this->subscriptionService->getSubscriberDetails($subscriberId, $psychologistId);

        // Then get the subscriber history
        $subscriber = $this->subscriptionService->getSubscriberHistory($subscriberId);

        return $this->dataSuccessResponse(
            __('messages.subscriber_history_retrieved'),
            new SubscriberHistoryResource($subscriber)
        );
    }

    public function addPoints(AddPointsRequest $request)
    {
        $psychologistId = auth('sanctum')->id();

        $this->subscriptionService->addPoints($request->validated(), $psychologistId);

        return $this->dataSuccessResponse(__('messages.points_added_successfully'), null);
    }
}
