<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExercisePlanDayExercise extends Model
{
    use HasFactory;

    protected $fillable = [
        'exercise_plan_day_id',
        'exercise_id',
    ];

    public function exercisePlanDay()
    {
        return $this->belongsTo(ExercisePlanDay::class);
    }

    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }
}
