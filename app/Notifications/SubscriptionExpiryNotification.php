<?php

namespace App\Notifications;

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
        return ['fcm'];
    }

    public function toFcm($notifiable)
    {
        
    
        return [
            'title' => __('notifications.subscription.title'),
            'body' => __('notifications.subscription.body', [
                'days' => $this->daysLeft
            ]),
            'data' => [
                'type' => 'subscription_reminder',
                'days_left' => $this->daysLeft
            ]
        ];
    }
}