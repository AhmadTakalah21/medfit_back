<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubscriberHistoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'gender' => $this->gender,
            'birthday' => $this->birthday,
            'is_active' => $this->is_active,
            'status' => $this->status,
            'current_level' => $this->currentLevel() ? [
                'id' => $this->currentLevel()->id,
                'name' => $this->currentLevel()->name,
                'time' => $this->currentLevel()->time,
            ] : null,
            'informations_history' => $this->informations->map(function ($info) {
                return [
                    'id' => $info->id,
                    'age' => $info->age,
                    'weight' => $info->weight,
                    'length' => $info->length,
                    'chronic_diseases' => $info->chronic_diseases,
                    'waist_circumference' => $info->waist_circumference,
                    'chest' => $info->chest,
                    'shoulder' => $info->shoulder,
                    'thigh_circumference' => $info->thigh_circumference,
                    'forearm_circumference' => $info->forearm_circumference,
                    'created_at' => $info->created_at?->toDateTimeString(),
                ];
            }),
            'levels_history' => $this->levels->map(function ($level) {
                return [
                    'id' => $level->id,
                    'name' => $level->name,
                    'time' => $level->time,
                    'pivot' => [
                        'created_at' => $level->pivot->created_at?->toDateTimeString(),
                        'updated_at' => $level->pivot->updated_at?->toDateTimeString(),
                    ],
                ];
            }),
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
} 