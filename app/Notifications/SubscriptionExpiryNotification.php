<?php

namespace App\Notifications;

use App\Services\NotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class SubscriptionExpiryNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $daysLeft;

    public function __construct($daysLeft)
    {
        $this->daysLeft = $daysLeft;
    }

    public function via($notifiable)
    {
        return ['database','fcm'];
    }

    
    public function toFcm($notifiable)
    {
        $locale = app()->getLocale();
        
        return [
            'title' => __('notifications.subscription.title', [], $locale),
            'body' => __('notifications.subscription.body', [
                'days' => $this->daysLeft
            ], $locale),
            'data' => [
                'type' => 'subscription_reminder',
                'days_left' => $this->daysLeft
            ]
        ];
    }
    
    public function toDatabase($notifiable)
    {
        return NotificationService::create(
            receiver: $notifiable,
            sender: null,
            type: 'subscription',
            translationData: ['days' => $this->daysLeft],
            data: ['days_left' => $this->daysLeft]
        );
    }
}