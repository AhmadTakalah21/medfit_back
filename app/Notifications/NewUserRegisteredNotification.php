<?php

namespace App\Notifications;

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
        return ['fcm']; 
    }

    public function toFcm($notifiable)
    {


        return [
            'title' =>__('notifications.new_user.title'),
            'body' => __('notifications.new_user.body', [
                'name' => $this->user->name
            ]),
            'data' => [
                'type' => 'new_user',
                'user_id' => $this->user->id
            ]
        ];
    }

}
