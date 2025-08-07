<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuidelineTranslation extends Model
{
    public $timestamps = false;
    protected $fillable = ['guideline_id', 'title', 'description', 'locale'];

    public function guideline()
    {
        return $this->belongsTo(Guideline::class);
    }
}
