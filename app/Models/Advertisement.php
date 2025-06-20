<?php

namespace App\Models;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Advertisement extends Model implements TranslatableContract
{
    /** @use HasFactory<\Database\Factories\AdvertisementFactory> */
    use HasFactory, Translatable;

    public $translatedAttributes = ['title', 'description'];
    protected $fillable = [
        'start_date',
        'end_date',
    ];
}
