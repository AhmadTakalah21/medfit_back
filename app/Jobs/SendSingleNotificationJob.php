<?php

namespace App\Jobs;

use App\Models\Notification;
use App\Models\User;
use App\Services\FirebaseService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendSingleNotificationJob implements ShouldQueue
{
    use Queueable;

    public $notificationId;

    public function __construct($notificationId)
    {
        $this->notificationId = $notificationId;
    }

    public function handle()
    {
        $notification = Notification::find($this->notificationId);
        if (!$notification || $notification->is_sent) {
            return;
        }

        $user = User::find($notification->receiver_id);

        if ($user && $user->fcm_token) {
            app(FirebaseService::class)->sendToToken(
                $user->fcm_token,
                $notification->title,
                $notification->message,
                $notification->image_url,
                []
            );

            $notification->update(['is_sent' => true]);
        }
    }
}
