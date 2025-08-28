<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\Notification\NotificationResource;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $nots = Notification::where('receiver_id', user()->id)
            ->where('is_sent', 1)
            ->latest()
            ->paginate($request->per_page);
            
            return $this->paginateSuccessResponse(
            __('messages.done'),
            NotificationResource::collection($nots)
        );
    }
}
