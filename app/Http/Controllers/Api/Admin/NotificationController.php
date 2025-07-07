<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SendNotificationRequest;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{

    public function __construct(protected NotificationService $notificaionService){}


    public function send(SendNotificationRequest $request){

        $this->notificaionService->send($request->validated());


        return $this->successResponse(__('messages.done'));

    }
    
}
