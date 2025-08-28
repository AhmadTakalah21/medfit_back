<?php


namespace App\Services;

use App\Models\Notification;
use App\Models\Subscription;
use App\Models\User;
use App\Notifications\CustomNotification;
use Carbon\Carbon;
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
                if ($user->roles[0]->name != 'user') {
                    continue;
                }
                $this->dispatchNotifications([$user], $data);
            }
        else {

            $this->storeScheduledNotification($data, $users);
        }
    }


    /**
     * Convert local time with offset to UTC
     *
     * @param string $localTime Format "H:i" (e.g., "14:30")
     * @param string $offset Format "+HH:MM" or "-HH:MM" (e.g., "+03:00")
     * @return string UTC time in "H:i" format
     */
    protected function convertToUtc(string $localTime, string $offset): string
    {
        try {

            return Carbon::createFromFormat('H:i', $localTime)
                ->shiftTimezone($this->normalizeOffset($offset))
                ->utc()
                ->format('H:i');
        } catch (\Exception $e) {

            return $localTime;
        }
    }


    protected function normalizeOffset(string $offset): string
    {


        $cleaned = preg_replace('/[^0-9:+.-]/', '', $offset);


        if (preg_match('/^([+-]?)(\d{1,2}):?(\d{2})/', $cleaned, $matches)) {
            $sign = $matches[1] ?: '+';
            $hours = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
            $minutes = $matches[3] ?? '00';
            return "{$sign}{$hours}:{$minutes}";
        }

        return '+00:00';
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

        $subscriberIds = $data['userIds'] ?? match (user()->roles[0]->name) {
            'coach' => user()->coachSubscriptions()->pluck('user_id'),
            'dietitian' => user()->dietitianSubscriptions()->pluck('user_id'),
            'doctor' => user()->doctorSubscriptions()->pluck('user_id'),
            default => null,
        };

        if (!empty($data['image'])) {
            $data['imageUrl'] = CustomNotification::handleImageUpload($data['image']);
        }

        if (!isset($data['time']) ||  empty($data['time'])) {
            $subscribers = $this->getSubscribers($subscriberIds);
            $this->dispatchNotifications($subscribers, $data);
        } else {

            $this->storeScheduledNotification($data, $subscriberIds);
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


    public function dispatchNotifications($users, array $data): void
    {
        foreach ($users as $user) {
            try {
                if ($user->fcm_token) {
                    app(FirebaseService::class)->sendToToken(
                        $user->fcm_token,
                        $data['title'],
                        $data['message'],
                        $data['imageUrl'] ?? null,
                        []
                    );
                }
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



    protected function storeScheduledNotification($data, $users)
    {

        $normalizedOffset = $this->normalizeOffset($data['tz'] ?? '+00:00');
        $utcTime = $this->convertToUtc($data['time'], $normalizedOffset);

        foreach ($users as $user) {
            Notification::create([
                'title'       => $data['title'],
                'message'     => $data['message'],
                'image_url'   => $data['imageUrl'] ?? null,
                'data'        => $data['data'] ?? null,
                'sender_id'   => user()->id,
                'receiver_id' => $user->id,
                'send_at'     => $utcTime,
                'timezone_offset' => $normalizedOffset,
                'is_sent'     => false,
            ]);
        }
    }

    public function getForAdmin($request)
    {
        return Notification::where(function ($q) {
            $q->where('sender_id', user()->id)
                ->orWhere('receiver_id', user()->id);
        })
            ->select('title', 'message', 'image_url', 'data', 'sender_id', 'send_at', 'created_at')
            ->groupBy('title', 'message', 'image_url', 'data', 'sender_id', 'send_at', 'created_at')
            ->latest()
            ->paginate($request->per_page);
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

    public function getForDoctor($request)
    {
        $notifications = user()->notifications()->paginate(page: $request->page ?? 1, perPage: $request->per_page ?? 10);
        return $notifications;
    }
}
