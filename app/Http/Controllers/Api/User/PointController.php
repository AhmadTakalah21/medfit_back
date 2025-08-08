<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\Point;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PointController extends Controller
{
    public function getPointsData(Request $request)
    {
        $user = user();

        // إجمالي النقاط (يشمل القيم السالبة)
        $totalPoints = $user->points()->sum('points');

        // الحصول على النقاط الشهرية لآخر 12 شهر
        $monthlyPoints = Point::selectRaw('MONTH(created_at) as month, SUM(points) as total')
            ->where('subscriber_id', $user->id)
            ->where('created_at', '>=', Carbon::now()->subYear())
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->keyBy('month');

        // تجهيز البيانات التراكمية لكل شهر
        $chartData = [];
        $cumulative = 0;

        for ($m = 1; $m <= 12; $m++) {
            $monthPoints = isset($monthlyPoints[$m]) ? $monthlyPoints[$m]->total : 0;
            $cumulative += $monthPoints;
            $chartData[] = [
                'month' => Carbon::create()->month($m)->shortMonthName,
                'points' => (int) $cumulative
            ];
        }
        return $this->dataSuccessResponse(
            __('messages.done'),
            [
                'user_id' => $user->id,
                'total_points' => (int) $totalPoints,
                'chart_data' => $chartData
            ]
        );
    }
}
