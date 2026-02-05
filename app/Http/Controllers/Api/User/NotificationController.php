<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\Notification\NotificationResource;
use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __construct(protected NotificationService $notificationService)
    {
    }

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

    public function numOfNotRead()
    {
        return $this->dataSuccessResponse(
            'success',
            ['num_of_not_read' => $this->notificationService->numOfNotRead()],
        );
    }

    public function show($id)
    {
        return $this->dataSuccessResponse(
            'success',
            $this->notificationService->show($id),
        );
    }
}
