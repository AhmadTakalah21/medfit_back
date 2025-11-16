<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserInformationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $user = $this->user;
        return [
            'id' => $this->id,
            // 'age' => $user->birthday?->diffInYears() ?? 0,
            'weight' => $this->weight,
            'length' => $this->length,
            'chronic_diseases' => $this->chronic_diseases,

            'waist_circumference' => $this->waist_circumference,
            'chest' => $this->chest,
            'shoulder' => $this->shoulder,
            'thigh_circumference' => $this->thigh_circumference,
            'forearm_circumference' => $this->forearm_circumference,
            'created_at' => $this->created_at?->toDateTimeString(),

            'is_in_gym' => $this->is_in_gym,
            'train_problems' => $this->train_problems,
            'total_points' => $user->total_points,
        ];
    }
}
