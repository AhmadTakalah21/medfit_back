<?php

namespace App\Jobs;

use App\Models\Notification;
use App\Models\User;
use App\Services\FirebaseService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendScheduledNotificationsJob implements ShouldQueue
{
    use Queueable;
    public function handle()
    {
        $now = now();

        // جلب الإشعارات التي حان وقتها ولم تُرسل بعد
        $notifications = Notification::where('is_sent', false)
            ->where('send_at', '<=', $now)
            ->get();

        foreach ($notifications as $notification) {
            $user = User::find($notification->receiver_id);

            if ($user && $user->fcm_token) {
                app(FirebaseService::class)->sendToToken(
                    $user->fcm_token,
                    $notification->title,
                    $notification->message,
                    $notification->image_url,
                    []
                );

                // تحديث الحالة
                $notification->update(['is_sent' => true]);
            }
        }
    }
}
