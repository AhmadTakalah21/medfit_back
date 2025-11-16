<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Information extends Model
{
    /** @use HasFactory<\Database\Factories\InformationFactory> */
    use HasFactory;

    protected $fillable = [
        'age',
        'weight',
        'length',
        'chronic_diseases',
        'level_id',
        'waist_circumference',
        'chest',
        'shoulder',
        'thigh_circumference',
        'forearm_circumference',
        'user_id',
        'is_in_gym',
        'train_problems'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
