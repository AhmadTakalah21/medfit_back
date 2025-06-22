<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DepartmentTranslation extends Model
{
    /** @use HasFactory<\Database\Factories\DepartmentTranslationFactory> */
    use HasFactory;

    public $timestamps = false;
    protected $fillable = ['name', 'locale', 'department_id'];
}
