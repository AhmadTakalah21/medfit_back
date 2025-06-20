<?php

namespace App\Models;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
class Item extends Model implements HasMedia, TranslatableContract
{
    /** @use HasFactory<\Database\Factories\ItemFactory> */
    use HasFactory, InteractsWithMedia, Translatable;

    public $translatedAttributes = ['name', 'description'];
    protected $fillable = [
        'price',
    ];
}
