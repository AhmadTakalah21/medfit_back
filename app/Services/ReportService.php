<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Models\Report;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ReportService
{

    public FirebaseService $firebase;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    public function create(array $data, int $id)
    {
        Log::info($data);
        $employee = Auth::user();
        $user = User::query()->findOrFail($id);

        $data['user_id'] = $id;
        $data['name'] = $user->name;
        $data['age'] = $user->information?->age ?: 20;
        $data['length'] = $user->information?->length ?: 160;
        $data['current_weight'] = $user->information?->weight ?: 50;
        $data['weight_before_subscription'] = $user->information?->weight ?: 50;
        $data['health_evaluation'] = $data['health'] ?? null;
        $data['psycology_evaluation'] = $data['psychology'] ?? null;
        $data['behavior_evaluation'] = $data['behavior'] ?? null;
        $data['received_plans_count'] = $data['plans_count'] ?? null;

        $foreignKey = match ($employee->getRoleNames()->first()) {
            'doctor' => 'doctor_id',
            'psychologist' => 'psychologist_id',
            'dietitian' => 'dietitian_id',
            'coach' => 'coach_id'
        };

        $data[$foreignKey] = $employee->id;
        $report = $user->report()->where($foreignKey, $employee->id)->first();

        $admin = User::whereHas('roles', function ($q) {
            $q->where('name', 'admin');
        })->first();

        $notification = Notification::create([
            'sender_id' => user()->id,
            'receiver_id' => $admin->id,
            'send_at' => now()->format('H:i'),
            'is_sent' => true,
        ]);

        $notification->translations()->create([
            'locale' => 'ar',
            'title' => trans('notifications.new_report.title', [], 'ar'),
            'message' => trans('notifications.new_report.body', [
                'customer' => $user->name,
                'user' => $employee->name,
            ], 'ar'),
        ]);

        $notification->translations()->create([
            'locale' => 'en',
            'title' => trans('notifications.new_report.title', [], 'en'),
            'message' => trans('notifications.new_report.title', [
                'customer' => $user->name,
                'user' => $employee->name,
            ], 'en'),
        ]);

        if ($admin->fcm_token != null) {
            $local = $admin->locale ?? 'ar';
            $this->firebase->sendToToken(
                $admin->fcm_token,
                trans('notifications.new_report.title', [], $local),
                trans('notifications.new_report.body', [
                    'customer' => $user->name,
                    'user' => $employee->name,
                ], $local),
            );
        }

        if ($report == null) {
            $report = Report::query()
                ->create($data);
        } else {
            $report->update($data);
        }

        return $user;
    }

    public function show($id)
    {
        $user = User::query()->findOrFail($id);

        $report = Report::query()->where('user_id', $user->id)->get();

        return $report;
    }
}
