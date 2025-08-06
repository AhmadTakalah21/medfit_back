<?php

namespace App\Services;

use App\Models\Rating;
use App\Models\User;

class RatingService
{
    public function storeOrUpdate(array $data, User $user): Rating
    {
        return Rating::updateOrCreate(
            ['user_id' => $user->id],
            [
                'rating'  => $data['rating'],
                'comment' => $data['comment'] ?? null,
            ]
        );
    }
}
