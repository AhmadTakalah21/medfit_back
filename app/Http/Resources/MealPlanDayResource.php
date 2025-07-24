<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MealPlanDayResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'day' => (int)$this->day,
            'meals' => MealResource::collection($this->whenLoaded('meals')),
        ];
    }
}
