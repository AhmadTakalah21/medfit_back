<?php


namespace App\Services;

use App\Models\Notification;
use App\Models\Subscription;
use App\Models\User;
use App\Notifications\CustomNotification;

class NotificationService
{

    public static function create(User $receiver, ?User $sender, string $type, array $translationData, array $data = []): Notification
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



    public function sendToUsers(array $data)
    {


        $usersQuery = User::whereNotNull('fcm_token');

        if (isset($data['user_ids']))
            $usersQuery->whereIn('id', $data['user_ids']);

        $usersQuery->chunk(200, function ($users) use ($data) {
            foreach ($users as $user) {
                $user->notify(new CustomNotification(
                    title: $data['title'],
                    body: $data['body'],
                    data: $data['data'] ?? [],
                ));
            }
        });
    }

    public function sendToSubscribers(array $data)
    {


        $subscriberIds = $data['subscribers_ids'] ?? user()->subscriptions()->pluck('id');

        $this->getSubscribers($subscriberIds)
            ->chunk(200, function ($users) use ($data) {
                $this->dispatchNotifications($users, $data);
            });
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
            $user->notify(new CustomNotification(
                title: $data['title'],
                body: $data['body'],
                data: $this->prepareNotificationData($data),
            ));
        }
    }


    protected function prepareNotificationData(array $data): array
    {
        return array_merge($data['data'] ?? [], [
            'sender_role' => user()->getRoleNames()->first(),
            'sent_at' => now()->toISOString()
        ]);
    }

    public function getForAdmin($request)
    {
        // $notifications = user()->notifications;
        // return $notifications;
        return Notification::where('receiver_id', user()->id)->paginate($request->per_page);
    }

    public function getForDietitian()
    {

        $notifications = user()->notifications;
        return $notifications;
    }

    public function getForCoach()
    {
        $notifications = user()->notifications;
        return $notifications;
    }
}
