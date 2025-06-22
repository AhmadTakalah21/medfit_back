<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Code extends Model
{
    /** @use HasFactory<\Database\Factories\CodeFactory> */
    use HasFactory;

    protected $fillable = [
        'code',
        'department_id',
        'status',
        'start_date',
        'end_date'
    ];
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    public function users()
    {
        return $this->belongsToMany(User::class)->withTimestamps()->withPivot('status');
    }
    public function scopeSearch($query, $value)
    {
        return $query->where('code', 'like', "%{$value}%")
            ->orWhere('status', 'like', "%{$value}%");
    }
}
