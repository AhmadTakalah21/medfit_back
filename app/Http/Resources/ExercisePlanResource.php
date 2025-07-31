<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ExercisePlanResource extends JsonResource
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
            'name' => $this->name,
            'coach_id' => $this->coach_id,
            'coach' => $this->whenLoaded('coach', function () {
                return [
                    'id' => $this->coach->id,
                    'name' => $this->coach->name,
                    'email' => $this->coach->email,
                ];
            }),
            'days' => ExercisePlanDayResource::collection($this->whenLoaded('exercisePlanDays')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
} 