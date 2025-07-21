<?php

namespace App\Models;

use App\Enums\UnitEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'unit',
        'calories',
        'carbs',
        'proteins',
        'dietitian_id',
    ];

    protected $casts = [
        'unit' => UnitEnum::class,
    ];

    public function dietitian()
    {
        return $this->belongsTo(User::class, 'dietitian_id');
    }

    public function scopeSearch($query, $name)
    {
        $query->where('name', 'like', '%' . $name . '%');
    }
}
