<?php

namespace App\Http\Resources;

use App\Enums\WeekDayEnum;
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
        // Get existing exercise plan days
        $existingDays = $this->whenLoaded('exercisePlanDays', collect(), collect());
        
        // Create a collection of all 7 days
        $allDays = collect();
        
        foreach (WeekDayEnum::cases() as $weekDay) {
            $existingDay = $existingDays->firstWhere('day', $weekDay->value);
            
            if ($existingDay) {
                // Use existing day with exercises
                $allDays->push($existingDay);
            } else {
                // Create a placeholder day with no exercises
                $placeholderDay = (object) [
                    'id' => null,
                    'exercise_plan_id' => $this->id,
                    'day' => $weekDay->value,
                    'day_name' => $this->getDayName($weekDay->value),
                    'exercises' => collect([]), // Empty collection for exercises
                ];
                $allDays->push($placeholderDay);
            }
        }
        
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
            'days' => ExercisePlanDayResource::collection($allDays),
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