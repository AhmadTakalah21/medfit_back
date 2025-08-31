<?php

namespace App\Http\Controllers\Api\Admin;

use App\Enums\UserStatusEnum;
use App\Http\Controllers\Controller;
use App\Models\Code;
use App\Models\CodeUser;
use App\Models\Information;
use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatisticController extends Controller
{
    public function index(Request $request)
    {
        $acitveUsersCount = User::where('status', UserStatusEnum::ACTIVE->value)->count();

        $dietitianUsersCount = Subscription::whereNotNull('dietitian_id')->count();
        $exerciseUsersCount = Subscription::whereNotNull('coach_id')->count();

        $maleUsersCount = User::where('gender', 'male')->count();

        $femaleUsersCount = User::where('gender', 'female')->count();

        $avgAge = round(
            User::whereNotNull('birthday')
                ->get()
                ->avg(function ($user) {
                    return Carbon::parse($user->birthday)->age;
                }),
            2
        );

        $latestInfoPerUser = Information::select('information.*')
            ->join(DB::raw('(SELECT user_id, MAX(id) as latest_id FROM information GROUP BY user_id) as latest_records'), function ($join) {
                $join->on('information.id', '=', 'latest_records.latest_id');
            })
            ->get();

        $mostUsedCode = CodeUser::select('code_id as code', DB::raw('COUNT(*) as total'))
            ->groupBy('code_id')
            ->orderByDesc('total')
            ->first();

        $mostUsedCode->code = Code::query()->find($mostUsedCode->code)?->code;

        // حساب المتوسطات
        $avgWeight = round($latestInfoPerUser->avg('weight'), 2);
        $avgLength = round($latestInfoPerUser->avg('length'), 2);

        return $this->dataSuccessResponse(
            __('messages.done'),
            [
                'active_users' => $acitveUsersCount,
                'dietitian_users' => $dietitianUsersCount,
                'exercise_users' => $exerciseUsersCount,
                'male_users' => $maleUsersCount,
                'female_users' => $femaleUsersCount,
                'avg_ages_users' => $avgAge,
                'avg_weights_users' => $avgWeight,
                'avg_lengths_users' => $avgLength,
                'most_used_code' => $mostUsedCode,
            ]
        );
    }
}
