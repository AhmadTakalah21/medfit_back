<?php


namespace App\Services;

use App\Models\User;
use App\Notifications\AdminCustomNotification;

class NotificationService {

    public function send(array $data)
    {
        

        $notification = new AdminCustomNotification(
            $data['title'],
            $data['body'],
            $data['data'] ?? []
        );

        if (isset($data['send_to_all'])) {
            $users = User::whereNotNull('fcm_token')->cursor();
        } else {
            $users = User::whereIn('id', $data['user_ids'] ?? [])
                        ->whereNotNull('fcm_token')
                        ->cursor();
        }

        
        $users->each->notify($notification);

       
    }





}