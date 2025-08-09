<?php

namespace App\Console\Commands;

use App\Jobs\SendSingleNotificationJob;
use App\Models\Notification;
use App\Models\User;
use App\Services\FirebaseService;
use Illuminate\Console\Command;

class SendScheduledNotificationsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notifications:send-scheduled';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send the scheduled notifications that are due.';

    /**
     * Execute the console command.
     */
    // public function handle()
    // {
    //     $currentTime = now()->format('H:i');

    //     // جلب الإشعارات المخصصة لهذا الوقت والتي لم تُرسل اليوم
    //     $notifications = Notification::where('send_at', $currentTime)
    //         ->where('is_sent', false)
    //         ->get();

    //     if ($notifications->isEmpty()) {
    //         $this->info("No notifications scheduled for {$currentTime}.");
    //         return;
    //     }

    //     foreach ($notifications as $notification) {
    //         $user = User::find($notification->receiver_id);

    //         if ($user && $user->fcm_token) {
    //             app(FirebaseService::class)->sendToToken(
    //                 $user->fcm_token,
    //                 $notification->title,
    //                 $notification->message,
    //                 $notification->image_url,
    //                 []
    //             );

    //             // تحديث الحالة حتى لا يتكرر الإرسال في نفس اليوم
    //             $notification->update(['is_sent' => true]);
    //         }
    //     }

    //     $this->info("{$notifications->count()} notifications sent for {$currentTime}.");
    // }
    public function handle()
    {
        $currentTime = now()->format('H:i');

        // جلب الإشعارات المجدولة لهذا الوقت والتي لم يتم إرسالها بعد
        $notifications = Notification::whereBetween('send_at', [
            now()->format('H:i'), 
            now()->addMinutes(2)->format('H:i')
        ])
        ->where('is_sent', false)
        ->get();

        
        logger()->debug($notifications);

        if ($notifications->isEmpty()) {
            $this->info("No notifications scheduled for {$currentTime}.");
            return;
        }

        foreach ($notifications as $notification) {
            $user = User::find($notification->receiver_id);

            if ($user && $user->fcm_token) {
                // إرسال الإشعار
                app(FirebaseService::class)->sendToToken(
                    $user->fcm_token,
                    $notification->title,
                    $notification->message,
                    $notification->image_url,
                    []
                );

                // تحديث حالة الإشعار الحالي
                $notification->update([
                    'is_sent' => true,
                    'updated_at' => now(),
                ]);

                // إنشاء نسخة جديدة من الإشعار ليوم الغد بنفس الساعة
                Notification::create([
                    'title'       => $notification->title,
                    'message'     => $notification->message,
                    'image_url'   => $notification->image_url,
                    'data'        => $notification->data,
                    'sender_id'   => $notification->sender_id,
                    'receiver_id' => $notification->receiver_id,
                    'send_at'     => $notification->send_at, // نفس الوقت
                    'is_sent'     => false,
                ]);
            }
        }

        $this->info("{$notifications->count()} notifications sent for {$currentTime}.");
    }
}
