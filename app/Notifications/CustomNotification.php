<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use App\Models\User;

class CustomNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $title,
        public string $body,
        public array $data = [],
        public ?User $sender = null,
    ) {}

    public function via($notifiable)
    {
        return ['database', 'fcm'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => $this->title,
            'body' => $this->body,
            'data' => $this->prepareNotificationData(),
            'sender_id' => $this->sender?->id,
            'created_at' => now()->toISOString()
        ];
    }

    public function toFcm($notifiable)
    {
        return [
            'notification' => [
                'title' => $this->title,
                'body' => $this->body,
                'sound' => 'default',
            ],
            'data' => $this->prepareNotificationData()
        ];
    }

    protected function prepareNotificationData(): array
    {
        return array_merge($this->data, [
            'sender_id' => $this->sender?->id,
            'sender_role' => $this->sender?->getRoleNames()->first(),
            'sender_name' => $this->sender?->name,
            'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
            'timestamp' => now()->toISOString()
        ]);
    }
}