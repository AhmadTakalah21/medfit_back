<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SendNotificationTOSubscribersRequest;
use App\Http\Requests\SendNotificationToUsersRequest;
use App\Http\Resources\NotificationResource;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{

    public function __construct(protected NotificationService $notificationService){}

    public function sendToUsers(SendNotificationToUsersRequest $request)
    {

        $this->notificationService->sendToUsers($request->validated());


        return $this->successResponse(__('messages.done'));

    }
    

    public function sendToSubscribers(SendNotificationTOSubscribersRequest $request)
    {

        $this->notificationService->sendToSubscribers($request->validated());


        return $this->successResponse(__('messages.done'));

    }

    public function getForAdmin()
    {
        $notifications = $this->notificationService->getForAdmin();
        
        return $this->dataSuccessResponse( __('messages.done'), NotificationResource::collection($notifications));
    }

    public function getForDietitian()
    {

        
        $notifications = $this->notificationService->getForDietitian();

        return $this->dataSuccessResponse( __('messages.done'), NotificationResource::collection($notifications));
    }


    public function getForCoach()
    {

        
        $notifications = $this->notificationService->getForCoach();
    
        return $this->dataSuccessResponse( __('messages.done'), NotificationResource::collection($notifications));    
    }

}
