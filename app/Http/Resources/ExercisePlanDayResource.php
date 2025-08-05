<?php

namespace App\Http\Resources;

use App\Enums\WeekDayEnum;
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
            'day_name' => $this->getDayName($this->day),
            'exercises' => $this->when($this->id !== null, function () {
                return ExerciseResource::collection($this->whenLoaded('exercises'));
            }, collect([])),
        ];
    }
    
    /**
     * Get the day name for a given day number
     */
    private function getDayName(int $day): string
    {
        return match($day) {
            WeekDayEnum::SUNDAY->value => 'Sunday',
            WeekDayEnum::MONDAY->value => 'Monday',
            WeekDayEnum::TUESDAY->value => 'Tuesday',
            WeekDayEnum::WEDNESDAY->value => 'Wednesday',
            WeekDayEnum::THURSDAY->value => 'Thursday',
            WeekDayEnum::FRIDAY->value => 'Friday',
            WeekDayEnum::SATURDAY->value => 'Saturday',
            default => 'Unknown'
        };
    }
} 