<?php


namespace App\Services;

use App\Models\Notification;
use App\Models\Subscription;
use App\Models\User;
use App\Notifications\CustomNotification;
use Exception;

class NotificationService
{

    public static function create(User $receiver, ?User $sender, string $type, array $translationData, array $data = [])
    {
        $locale = app()->getLocale();
        return Notification::create([
            'title' => __('notifications.' . $type . '.title', [], $locale),
            'body' => __('notifications.' . $type . '.body', $translationData, $locale),
            'sender_id' => $sender?->id,
            'receiver_id' => $receiver->id,
            'data' => $data
        ]);
    }
    // public function sendToUsers(array $data)
    // {
    //     $usersQuery = User::whereNotNull('fcm_token');
    //     if (isset($data['userIds']))
    //         $usersQuery->whereIn('id', $data['userIds']);
    //     if (!empty($data['image'])) {
    //         $data['imageUrl'] = CustomNotification::handleImageUpload($data['image']);
    //     }
    //     $usersQuery->chunk(200, function ($users) use ($data) {
    //         $this->dispatchNotifications($users, $data);
    //     });
    // }
    public function sendToUsers(array $data)
    {

        $usersQuery = User::whereNotNull('fcm_token');

        if (!empty($data['userIds'])) {
            $usersQuery->whereIn('id', $data['userIds']);
        }
        if (!empty($data['image'])) {
            $data['imageUrl'] = CustomNotification::handleImageUpload($data['image']);
        }

        $users = $usersQuery->get();

        if (!isset($data['time']) ||  empty($data['time']))
            foreach ($users as $user) {
                // if ($user->roles[0]->name != 'user') {
                //     continue;
                // }
                $this->dispatchNotifications([$user], $data);
            }
        foreach ($users as $user) {
            Notification::create([
                'title'       => $data['title'],
                'message'     => $data['message'],
                'image_url'   => $data['imageUrl'] ?? null,
                'data'        => $data['data'] ?? null,
                'sender_id'   => user()->id,
                'receiver_id' => $user->id,
                'send_at'     => $data['time'],
                'is_sent'     => false,
            ]);
        }
    }

    // public function sendToUsers(array $data)
    // {
    //     $usersQuery = User::whereNotNull('fcm_token');

    //     if (!empty($data['userIds'])) {
    //         $usersQuery->whereIn('id', $data['userIds']);
    //     }

    //     if (!empty($data['image'])) {
    //         $data['imageUrl'] = CustomNotification::handleImageUpload($data['image']);
    //     }

    //     $users = $usersQuery->get();

    //     foreach ($users as $user) {
    //         // الوقت بصيغة ساعة ودقيقة
    //         $sendAtTime = $data['time'] ?? now()->format('H:i');

    //         Notification::create([
    //             'title'       => $data['title'],
    //             'message'     => $data['message'],
    //             'image_url'   => $data['imageUrl'] ?? null,
    //             'data'        => $data['data'] ?? null,
    //             'sender_id'   => user()->id,
    //             'receiver_id' => $user->id,
    //             'send_at'     => $sendAtTime, // نخزنها كنص ساعة:دقيقة
    //             'is_sent'     => false
    //         ]);
    //     }
    // }

    public function sendToSubscribers(array $data)
    {

        $subscriberIds = $data['userIds'] ?? user()->subscriptions()->pluck('user_id');

        if (!empty($data['image'])) {
            $data['imageUrl'] = CustomNotification::handleImageUpload($data['image']);
        }

        if (!isset($data['time']) ||  empty($data['time'])) {
            $subscribers = $this->getSubscribers($subscriberIds);
            $this->dispatchNotifications($subscribers, $data);
        } else
            foreach ($subscriberIds as $subscriberId) {
                Notification::create([
                    'title'       => $data['title'],
                    'message'     => $data['message'],
                    'image_url'   => $data['imageUrl'] ?? null,
                    'data'        => $data['data'] ?? null,
                    'sender_id'   => user()->id,
                    'receiver_id' => $subscriberId,
                    'send_at'     => $data['time'],
                    'is_sent'     => false,
                ]);
            }
    }
    public function getSubscribers($subscriptionIds)
    {
        return Subscription::whereIn('id', $subscriptionIds)
            ->whereHas('user', fn($q) => $q->whereNotNull('fcm_token'))
            ->with('user:id,name,fcm_token')
            ->get()
            ->pluck('user')
            ->filter();
    }


    protected function dispatchNotifications($users, array $data): void
    {
        foreach ($users as $user) {
            try {
                app(FirebaseService::class)->sendToToken(
                    $user->fcm_token,
                    $data['title'],
                    $data['message'],
                    $data['imageUrl'] ?? null,
                    []
                );
            } catch (Exception $e) {
            }

            Notification::create([
                'title'       => $data['title'],
                'message'     => $data['message'],
                'image_url'   => $data['imageUrl'] ?? null,
                'data'        => $data['data'] ?? null,
                'sender_id'   => user()->id,
                'receiver_id' => $user->id,
                'send_at'     => now()->format('H:i'),
                'is_sent'     => true,
            ]);
        }
    }
    public function getForAdmin($request)
    {

        return Notification::where('receiver_id', user()->id)->paginate($request->per_page);
    }
    public function getForDietitian($request)
    {
        $notifications = user()->notifications()->paginate(page: $request->page ?? 1, perPage: $request->per_page ?? 10);

        return $notifications;
    }
    public function getForCoach($request)
    {
        $notifications = user()->notifications()->paginate(page: $request->page ?? 1, perPage: $request->per_page ?? 10);
        return $notifications;
    }
}
