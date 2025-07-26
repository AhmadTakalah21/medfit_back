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
            'tokens' => 'fMktRTBhSme7Jjwrk0gQct:APA91bFT8opJpE6YktPvOpyFLhvuGaPgl3OwEKeiKynMsTaE5mdOyWBihcVcgOFBiozLx762YK2XzZkxbkYZz7ueJ4DUzY8I62_aVlwkZqKCEcWlIu-etd8',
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

        $path = $imageFile->store('public/notification_images');
        return Storage::url($path);
    }
}
