<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class CodeUser extends Pivot
{
    protected $fillable = ['user_id', 'code_id', 'status'];
}
