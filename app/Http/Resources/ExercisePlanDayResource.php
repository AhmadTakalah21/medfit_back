<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ExercisePlanDayResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'exercise_plan_id' => $this->exercise_plan_id,
            'day' => $this->day,
            'exercises' => ExerciseResource::collection($this->whenLoaded('exercises')),
        ];
    }
} 