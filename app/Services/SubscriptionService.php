<?php

namespace App\Services;

use App\Models\Information;
use App\Models\Point;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SubscriptionService
{
    public function getSubscribersByDietitian(int $dietitianId, $page, $perPage = 15)
    {
        return User::whereHas('subscriptions', function ($query) use ($dietitianId) {
            $query->Where('dietitian_id', $dietitianId);
        })->with(['information', 'subscriptions.coach', 'codes'])->latest()
            ->paginate(page: $page ?? 1, perPage: $perPage ?? 10);
    }

    public function getSubscribersByCoach(int $coachId, $perPage = 15)
    {
        return User::whereHas('subscriptions', function ($query) use ($coachId) {
            $query->Where('coach_id', $coachId);
        })->with(['information', 'subscriptions.dietitian', 'codes'])->latest()
            ->paginate(page: $request->page ?? 1, perPage: $request->per_page ?? 10);
    }
    public function getSubscribersByDoctor(int $doctorId, $perPage = 15)
    {
        return User::whereHas('subscriptions', function ($query) use ($doctorId) {
            $query->Where('doctor_id', $doctorId);
        })->with(['information', 'subscriptions.dietitian', 'codes'])->latest()
            ->paginate(page: $request->page ?? 1, perPage: $request->per_page ?? 10);
    }

    public function getSubscribersByPsychologist(int $psychologistId, $perPage = 15)
    {
        return User::whereHas('subscriptions', function ($query) use ($psychologistId) {
            $query->where('psychologist_id', $psychologistId);
        })->with(['information', 'subscriptions.dietitian', 'codes'])->latest()
            ->paginate(page: $request->page ?? 1, perPage: $request->per_page ?? 10);
    }

    public function getSubscriberDetails(int $subscriberId, int $followerId)
    {
        return Subscription::where('user_id', $subscriberId)
            ->where(function ($query) use ($followerId) {
                $query->where('dietitian_id', $followerId)
                    ->orWhere('coach_id', $followerId)
                    ->orWhere('doctor_id', $followerId)
                    ->orWhere('psychologist_id', $followerId);
            })
            ->with(['user.information', 'doctor', 'coach', 'dietitian', 'user.levels'])
            ->firstOrFail();
    }

    public function updateSubscriberInformation(int $userId, array $data)
    {
        return DB::transaction(function () use ($userId, $data) {
            $user = User::findOrFail($userId);

            // Update or create information
            $informationData = array_intersect_key($data, array_flip([
                'age',
                'weight',
                'length',
                'chronic_diseases',
                'waist_circumference',
                'chest',
                'shoulder',
                'thigh_circumference',
                'forearm_circumference'
            ]));

            if (!empty($informationData)) {
                // Use the Information model directly to avoid ambiguous column issues
                Information::updateOrCreate(
                    ['user_id' => $userId],
                    $informationData
                );

                // if ($user->fcm_token) {

                $this->sendSubscriberUpdateNotification($user);
                // }
            }

            return $user->load('information');
        });
    }


    public function getSubscriberHistory(int $subscriberId)
    {
        return User::where('id', $subscriberId)
            ->with(['informations' => function ($query) {
                $query->orderBy('created_at', 'desc');
            }, 'levels'])
            ->firstOrFail();
    }

    public function addPoints(array $data, int $userId)
    {
        return DB::transaction(function () use ($data, $userId) {
            $points = $data['points'];
            $subscriberIds = $data['subscribers'];
            $sender = User::findOrFail($userId);
            // Create point records for each subscriber
            foreach ($subscriberIds as $subscriberId) {
                Point::create([
                    'points' => $points,
                    'user_id' => $userId, // The coach/dietitian adding the points
                    'subscriber_id' => $subscriberId, // The subscriber receiving the points
                ]);

                $subscriber = User::find($subscriberId);
                // if ($subscriber && $subscriber->fcm_token) {
                $this->sendPointsNotification($subscriber, $sender, $points);
                // }
            }

            return true;
        });
    }

    protected function sendSubscriberUpdateNotification(User $user)
    {
        $local = $user->locale ?? 'ar';
        $notificationData = [
            'title' =>  trans('notifications.profile_updated.title', [], $local),
            'message' => trans('notifications.profile_updated.body', [], $local),
            'imageUrl' => null,
            'data' => [
                'type' => 'profile_update',
                'user_id' => $user->id,
            ],
        ];

        // Send to the subscriber (user)
        app(NotificationService::class)->dispatchNotifications(
            [$user],
            $notificationData
        );
    }

    protected function sendPointsNotification(User $subscriber, User $sender, int $points)
    {
        $local = $subscriber->locale ?? 'ar';
        $notificationData = [
            'title' => __('notifications.add_ponts.title', [], $local),
            // 'message' => "{$sender->name} awarded you {$points} points.",
            'message' => __('notifications.add_ponts.body', [
                'sender' => $sender->name,
                'points' => $points,
            ], $local),
            'imageUrl' => null,
            'data' => [
                'type' => 'points_update',
                'sender_id' => $sender->id,
                'points' => $points,
            ],
        ];

        app(NotificationService::class)->dispatchNotifications(
            [$subscriber],
            $notificationData
        );
    }
}
