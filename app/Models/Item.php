<?php

namespace App\Models;

use App\Traits\HasTranslation;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Item extends Model
{
    use HasFactory, HasTranslation;

    protected $fillable = [
        'image_path',
        'link',
        'level_id',
        'price',
    ];

    public function level()
    {
        return $this->belongsTo(Level::class);
    }
    public function scopeType($query, $value)
    {
        $query->whereHas('level', function ($q) use ($value) {
            $q->where('type', $value);
        });
    }
    public function scopeSearch($query, $value)
    {
        return $query->where(function ($q) use ($value) {
            $q->where('price', 'like', "%{$value}%")
                ->orWhereHas('translations', function ($q2) use ($value) {
                    $q2->where('name', 'like', "%{$value}%")
                        ->orWhere('description', 'like', "%{$value}%");
                });
        });
    }
}
