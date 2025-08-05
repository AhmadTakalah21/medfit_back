<?php

namespace App\Services;

use App\Models\Information;
use App\Models\Point;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SubscriptionService
{
    public function getSubscribersByDietitian(int $dietitianId, $perPage = 15)
    {
        return User::whereHas('subscriptions', function ($query) use ($dietitianId) {
            $query->Where('dietitian_id', $dietitianId);
        })->with(['information', 'subscriptions.coach'])->latest()
            ->paginate(page: $request->page ?? 1, perPage: $request->per_page ?? 10);
    }

    public function getSubscribersByCoach(int $coachId, $perPage = 15)
    {
        return User::whereHas('subscriptions', function ($query) use ($coachId) {
            $query->Where('coach_id', $coachId);
        })->with(['information', 'subscriptions.dietitian'])->latest()
            ->paginate(page: $request->page ?? 1, perPage: $request->per_page ?? 10);
    }

    public function getSubscriberDetails(int $subscriberId, int $followerId)
    {
        return Subscription::where('user_id', $subscriberId)
            ->where(function ($query) use ($followerId) {
                $query->where('dietitian_id', $followerId)
                    ->orWhere('coach_id', $followerId);
            })
            ->with(['user.information', 'coach', 'dietitian', 'user.levels'])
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

            // Create point records for each subscriber
            foreach ($subscriberIds as $subscriberId) {
                Point::create([
                    'points' => $points,
                    'user_id' => $userId, // The coach/dietitian adding the points
                    'subscriber_id' => $subscriberId, // The subscriber receiving the points
                ]);
            }

            return true;
        });
    }
}
