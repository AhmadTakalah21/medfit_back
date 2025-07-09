<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SendNotificationTOSubscribersRequest;
use App\Http\Requests\SendNotificationToUsersRequest;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{

    public function __construct(protected NotificationService $notificaionService){}

    public function sendToUsers(SendNotificationToUsersRequest $request)
    {

        $this->notificaionService->sendToUsers($request->validated());


        return $this->successResponse(__('messages.done'));

    }
    

    public function sendToSubscribers(SendNotificationTOSubscribersRequest $request)
    {

        $this->notificaionService->sendToSubscribers($request->validated());


        return $this->successResponse(__('messages.done'));

    }

    public function getForAdmin()
    {
        
        $this->notificaionService->getForAdmin(); 

    }

    public function getForDietitian()
    {

        
        $this->notificaionService->getForDietitian();

    }


    public function getForCoach()
    {

        
        $this->notificaionService->getForCoach();
    }

}
