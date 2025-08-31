<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'age',
        'length',
        'weight_before_subscription',
        'health_evaluation',
        'psycology_evaluation',
        'behavior_evaluation',
        'current_weight',
        'received_plans_count',
        'coach_id',
        'doctor_id',
        'psychologist_id',
        'dietitian_id'
    ];

    protected $casts = [
        'length' => 'double',
        'weight_before_subscription' => 'double',
        'current_weight' => 'double'
    ];
}
