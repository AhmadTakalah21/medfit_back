<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SendNotificationTOSubscribersRequest;
use App\Http\Requests\SendNotificationToUsersRequest;
use App\Http\Resources\Notification\NotificationResource;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{

    public function __construct(protected NotificationService $notificationService)
    {
    }

    public function send(SendNotificationToUsersRequest $request)
    {
        $this->notificationService->sendToUsers($request->validated());
        return $this->successResponse(__('messages.done'));
    }


    public function sendToSubscribers(SendNotificationTOSubscribersRequest $request)
    {
        $this->notificationService->sendToSubscribers($request->validated());
        return $this->successResponse(__('messages.done'));
    }

    public function getForAdmin(Request $request)
    {
        $notifications = $this->notificationService->getForAdmin($request);
        return $this->paginateSuccessResponse(__('messages.done'), NotificationResource::collection($notifications));
    }

    public function getForDietitian(Request $request)
    {
        $notifications = $this->notificationService->getForDietitian($request);
        return $this->paginateSuccessResponse(__('messages.done'), NotificationResource::collection($notifications));
    }


    public function getForCoach(Request $request)
    {
        $notifications = $this->notificationService->getForCoach($request);
        return $this->paginateSuccessResponse(__('messages.done'), NotificationResource::collection($notifications));
    }

    public function getForDoctor(Request $request)
    {
        $notifications = $this->notificationService->getForDoctor($request);
        return $this->paginateSuccessResponse(__('messages.done'), NotificationResource::collection($notifications));
    }

    public function show($id)
    {
        return $this->dataSuccessResponse(
            'success',
            $this->notificationService->show($id),
        );
    }

    public function numOfNotRead()
    {
        return $this->dataSuccessResponse(
            'success',
            ['num_of_not_read' => $this->notificationService->numOfNotRead()],
        );
    }
}
