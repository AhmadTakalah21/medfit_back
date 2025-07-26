<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExercisePlanDay extends Model
{
    use HasFactory;

    protected $fillable = [
        'exercise_plan_id',
        'day',
    ];

    public function exercisePlan()
    {
        return $this->belongsTo(ExercisePlan::class);
    }

    public function exercises()
    {
        return $this->belongsToMany(Exercise::class, 'exercise_plan_day_exercises');
    }
}
