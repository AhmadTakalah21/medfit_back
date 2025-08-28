<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class CustomNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $title,
        public string $message,
        public ?string $imageUrl = null,
        public ?array $data = [],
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
            'message' => $this->message,
            'image_url' => $this->imageUrl,
            'data' => $this->data,
            'sender_id' => $this->sender?->id,
            'created_at' => now()->toISOString()
        ];
    }

    public function toFcm($notifiable)
    {
        $notification = [
            'tokens' => $notifiable->fcm_token,
            'notification' => [
                'title' => $this->title,
                'body' => $this->message,
                'sound' => 'default',
            ],
            'data' => $this->data
        ];

        // Add image to FCM notification if available
        if ($this->imageUrl) {
            $notification['notification']['image'] = $this->imageUrl;
        }

        return $notification;
    }

    /**
     * Handle the uploaded image file
     */
    public static function handleImageUpload($imageFile): ?string
    {
        if (!$imageFile) {
            return null;
        }

        $path = $imageFile->store('notification_images', 'public');
        return Storage::url($path);
    }
}
