<?php

namespace App\Http\Controllers\Api\User;

use App\Enums\DepartmentEnum;
use App\Http\Controllers\Controller;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index()
    {
        $user = user();
        // $subscriptions = user()->subscriptions()->where('status', 1)->get();
        $sub = Subscription::where('user_id', $user->id)->first();
        $data = [];
        if ($sub->dietitian_id) {
            $dietitian = User::find($sub->dietitian_id);
            $data[0]['department'] = DepartmentEnum::Nutrition->value;
            $data[0]['phone'] = $dietitian->phone;
        }
        if ($sub->coach_id) {
            $coach = User::find($sub->coach_id);
            $data[1]['department'] = DepartmentEnum::Sport->value;
            $data[1]['phone'] = $coach->phone;
        }
        return $this->dataSuccessResponse(__('messages.done'), $data);
    }
}
