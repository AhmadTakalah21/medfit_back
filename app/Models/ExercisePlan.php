<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExercisePlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'coach_id',
    ];

    public function exercisePlanDays()
    {
        return $this->hasMany(ExercisePlanDay::class);
    }

    public function coach()
    {
        return $this->belongsTo(User::class, 'coach_id');
    }
}
