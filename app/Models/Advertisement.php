<?php

namespace App\Models;

use App\Traits\HasTranslation;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Advertisement extends Model
{
    /** @use HasFactory<\Database\Factories\AdvertisementFactory> */
    use HasFactory, HasTranslation;


    protected $fillable = [
        'type',
        'image_path',
        'start_date',
        'end_date',
    ];

    public function scopeSearch($query, $value)
    {
        return $query->where(function ($q) use ($value) {
            $q->where('type', 'like', "%{$value}%")
                ->orWhereHas('translations', function ($q2) use ($value) {
                    $q2->where('title', 'like', "%{$value}%")
                        ->orWhere('description', 'like', "%{$value}%");
                });
        });
    }

    public function scopeActive($query)
    {
        return $query->where('end_date', '>=', now()->toDateString());
    }
}
