<?php

namespace App\Http\Controllers\Api\User;

use App\Enums\DepartmentEnum;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index()
    {
        $user = user();
        // $subscriptions = user()->subscriptions()->where('status', 1)->get();
        $sub = Subscription::where('user_id', $user->id)->latest()->first();
        $data = [];
        $data['plans'] = [];
        if ($sub) {
            if ($sub->dietitian_id) {
                $dietitian = User::find($sub->dietitian_id);
                $data['plans'][0]['department'] = DepartmentEnum::Nutrition->value;
                $data['plans'][0]['phone'] = $dietitian->phone;
            }
            if ($sub->coach_id) {
                $coach = User::find($sub->coach_id);
                $data['plans'][1]['department'] = DepartmentEnum::Sport->value;
                $data['plans'][1]['phone'] = $coach->phone;
            }
            if ($sub->doctor_id) {
                $coach = User::find($sub->coach_id);
                $data['plans'][2]['department'] = DepartmentEnum::Medicine->value;
                $data['plans'][2]['phone'] = $coach->phone;
            }
            if($sub->psychologist_id){
                $psy = User::find($sub->psychologist_id);
                $data['plans'][3]['department'] = DepartmentEnum::Psychologist->value;
                $data['plans'][3]['phone'] = $psy->phone;
            }
        }
        $data['emergencies_phone'] = Setting::first()->psychological_support_number;
        return $this->dataSuccessResponse(__('messages.done'), $data);
    }
}
