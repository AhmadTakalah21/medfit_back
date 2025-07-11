<?php

namespace App\Notifications;

use App\Services\NotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class NewUserRegisteredNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $user;

    public function __construct($user)
    {
        $this->user = $user;
    }

    public function via($notifiable)
    {
        return ['database','fcm']; 
    }

        public function toFcm($notifiable)
    {
        $locale = app()->getLocale(); // From middleware
        
        return [
            'title' => __('notifications.new_user.title', [], $locale),
            'body' => __('notifications.new_user.body', [
                'name' => $this->user->name
            ], $locale),
            'data' => [
                'type' => 'new_user',
                'user_id' => $this->user->id
            ]
        ];
    }

    public function toDatabase($notifiable)
    {
        return NotificationService::create(
            receiver: $notifiable,
            sender: $this->user,
            type: 'new_user',
            translationData: ['name' => $this->user->name],
            data: ['user_id' => $this->user->id]
        );
    }

}
