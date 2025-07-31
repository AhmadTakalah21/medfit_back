<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MealPlanResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'dietitian_id' => $this->dietitian_id,
            'dietitian' => $this->whenLoaded('dietitian', function () {
                return [
                    'id' => $this->dietitian->id,
                    'name' => $this->dietitian->name,
                    'email' => $this->dietitian->email,
                ];
            }),
            'plan_days' => MealPlanDayResource::collection($this->whenLoaded('mealPlanDays')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
