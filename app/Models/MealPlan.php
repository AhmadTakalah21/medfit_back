<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MealPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'dietitian_id',
    ];

    public function mealPlanDays()
    {
        return $this->hasMany(MealPlanDay::class);
    }

    public function dietitian()
    {
        return $this->belongsTo(User::class, 'dietitian_id');
    }

}
