<?php

namespace App\Services;

use Throwable;
use Kreait\Firebase\Factory;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class FirebaseService
{
    protected $messaging;

    public function __construct()
    {
        $firebase = (new Factory)
            ->withServiceAccount(storage_path('app/wellness_tracker_app_d8def_firebase_adminsdk_fbsvc_2356767e82.json'));

        $this->messaging = $firebase->createMessaging();
    }

    protected function buildNotification(string $title, string $body, ?string $image = null): Notification
    {
        $notification = Notification::create($title, $body);

        if ($image !== null) {
            $notification = $notification->withImageUrl($image);
        }

        return $notification;
    }

    public function sendToToken(string $token, string $title, string $body, ?string $image = null, array $data = []): void
    {
        try {
            $notification = $this->buildNotification($title, $body, $image);

            $message = CloudMessage::withTarget('token', $token)
                ->withNotification($notification)
                ->withData($data);

            $this->messaging->send($message);
        } catch (Throwable $e) {
            Log::error($e->getMessage() . ' ' . $e->getFile() . ' ' . $e->getLine());
        }
    }

    public function sendToTokens(array $tokens, string $title, string $body, ?string $image = null, array $data = []): void
    {
        $notification = $this->buildNotification($title, $body, $image);

        $messages = [];
        foreach ($tokens as $token) {
            $messages[] = CloudMessage::withTarget('token', $token)
                ->withNotification($notification)
                ->withData($data);
        }

        $this->messaging->sendAll($messages);
    }

    public function sendToTopic(string $topic, string $title, string $body, ?string $image = null, array $data = []): void
    {
        $notification = $this->buildNotification($title, $body, $image);

        $message = CloudMessage::withTarget('topic', $topic)
            ->withNotification($notification)
            ->withData($data);

        $this->messaging->send($message);
    }
}
