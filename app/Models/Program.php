<?php

namespace App\Models;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Program extends Model implements TranslatableContract
{
    /** @use HasFactory<\Database\Factories\ProgramFactory> */
    use HasFactory, Translatable;

    public $translatedAttributes = ['title', 'description'];
    protected $fillable = [
        'level_id',
    ];

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function contents(): HasMany
    {
        return $this->hasMany(Content::class);
    }
}
