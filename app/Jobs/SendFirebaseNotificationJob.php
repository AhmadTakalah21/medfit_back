<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\FirebaseService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendFirebaseNotificationJob implements ShouldQueue
{
    use Queueable;

    protected $user;
    protected $data;

    public function __construct(User $user, array $data)
    {
        $this->user = $user;
        $this->data = $data;
    }


    public function handle()
    {
        app(FirebaseService::class)->sendToToken(
            $this->user->fcm_token,
            $this->data['title'],
            $this->data['message'],
            $this->data['imageUrl'] ?? null,
            []
        );
    }
}
