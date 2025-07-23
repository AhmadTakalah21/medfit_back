<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MealPlanDay extends Model
{
    use HasFactory;

    protected $fillable = [
        'meal_plan_id',
        'day',
    ];

    public function mealPlan()
    {
        return $this->belongsTo(MealPlan::class);
    }

    public function meals()
    {
        return $this->belongsToMany(Meal::class, 'meal_plan_day_meal');
    }
}
