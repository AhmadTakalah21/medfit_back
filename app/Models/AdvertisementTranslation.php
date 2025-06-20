<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdvertisementTranslation extends Model
{
    /** @use HasFactory<\Database\Factories\AdvertisementTranslationFactory> */
    use HasFactory;

    public $timestamps = false;
    protected $fillable = ['title', 'description'];
}
