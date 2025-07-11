<?php

namespace App\Broadcasting;

use App\Models\User;
use App\Services\FirebaseService;
use Illuminate\Notifications\Notification;

class FcmChannel
{
    public function __construct(protected FirebaseService $firebaseService) {}

    public function send($notifiable, Notification $notification): void
    {
        $message = $notification->toFcm($notifiable);

        if (!empty($message['tokens'])) {
            $this->firebaseService->sendToTokens(
                $message['tokens'],
                $message['notification']['title'],
                $message['notification']['body'],
                $message['notification']['image'] ?? null,
                $message['data'] ?? []
            );
        }
    }

    // public function join(User $user): array|bool
    // {
    //     //
    // }
}