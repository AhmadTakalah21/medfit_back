<?php

namespace App\Http\Resources;

use App\Enums\WeekDayEnum;
use Illuminate\Http\Resources\Json\JsonResource;

class MealPlanDayResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'meal_plan_id' => $this->meal_plan_id,
            'day' => (int)$this->day,
            'day_name' => $this->getDayName($this->day),
            'meals' => $this->id !== null ? MealResource::collection($this->meals ?? collect()) : collect([]),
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
