<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MealPlanDayMeal extends Model
{
    use HasFactory;

    protected $fillable = [
        'meal_plan_day_id',
        'meal_id',
    ];

    public function mealPlanDay()
    {
        return $this->belongsTo(MealPlanDay::class);
    }

    public function meal()
    {
        return $this->belongsTo(Meal::class);
    }
}
