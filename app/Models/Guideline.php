<?php

namespace App\Models;

use App\Traits\HasTranslation;
use Illuminate\Database\Eloquent\Model;

class Guideline extends Model
{
    use HasTranslation;
    protected $fillable = ['category', 'is_active' , 'link'];
}
