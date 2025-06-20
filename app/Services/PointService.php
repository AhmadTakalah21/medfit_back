<?php

namespace App\Services;

use App\Models\Point;

class PointService
{
    public function showUserPoints($id)
    {
        $points = Point::whereUserId($id)->latest()->first();
        return $points;
    }
}