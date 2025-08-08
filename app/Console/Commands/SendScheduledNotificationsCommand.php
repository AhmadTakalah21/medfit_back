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
    public function handle()
    {
        $now = now();

        // جلب الإشعارات المستحقة للإرسال
        $notifications = Notification::where('is_sent', false)
            ->where('send_at', '<=', $now)
            ->pluck('id');

        if ($notifications->isEmpty()) {
            $this->info('There are no scheduled notifications currently.');
            return;
        }

        // توزيع كل إشعار كـ Job في الـ Queue
        foreach ($notifications as $notificationId) {
            dispatch(new SendSingleNotificationJob($notificationId));
        }
        //20 notifications were scheduled successfully.
        $this->info("{$notifications->count()} notifications were scheduled successfully.");
    }
}
