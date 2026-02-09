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
        $data['plans'] = [];

        if ($sub) {
            if ($sub->dietitian_id) {
                $dietitian = User::find($sub->dietitian_id);
                $data['plans'][] = [
                    'department' => DepartmentEnum::Nutrition->value,
                    'phone' => $dietitian->phone,
                ];
            }

            if ($sub->coach_id) {
                $coach = User::find($sub->coach_id);
                $data['plans'][] = [
                    'department' => DepartmentEnum::Sport->value,
                    'phone' => $coach->phone,
                ];
            }

            if ($sub->doctor_id) {
                $doctor = User::find($sub->doctor_id);
                $data['plans'][] = [
                    'department' => DepartmentEnum::Medicine->value,
                    'phone' => $doctor->phone,
                ];
            }

            if ($sub->psychologist_id) {
                $psy = User::find($sub->psychologist_id);
                $data['plans'][] = [
                    'department' => DepartmentEnum::Psychologist->value,
                    'phone' => $psy->phone,
                ];
            }
        }

        $data['emergencies_phone'] = Setting::first()->emergencies_phone;

        return $this->dataSuccessResponse(__('messages.done'), $data);

    }
}
