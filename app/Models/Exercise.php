<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Exercise extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'link',
        'coach_id',
    ];

    protected $casts = [
        'description' => 'array',
    ];


    public function coach()
    {
        return $this->belongsTo(User::class, 'coach_id');
    }
}
