<?php

namespace App\Http\Resources;

use App\Enums\WeekDayEnum;
use Illuminate\Http\Resources\Json\JsonResource;

class MealPlanResource extends JsonResource
{
    public function toArray($request)
    {
        // Get existing meal plan days
        $existingDays = $this->mealPlanDays ?? collect();
        
        // Create a collection of all 7 days
        $allDays = collect();
        
        foreach (WeekDayEnum::cases() as $weekDay) {
            $existingDay = $existingDays->firstWhere('day', $weekDay->value);
            
            if ($existingDay) {
                // Use existing day with meals
                $allDays->push($existingDay);
            } else {
                // Create a placeholder day with no meals
                $placeholderDay = (object) [
                    'id' => null,
                    'meal_plan_id' => $this->id,
                    'day' => $weekDay->value,
                    'day_name' => $this->getDayName($weekDay->value),
                    'meals' => collect([]), // Empty collection for meals
                ];
                $allDays->push($placeholderDay);
            }
        }
        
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
            'plan_days' => MealPlanDayResource::collection($allDays),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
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
