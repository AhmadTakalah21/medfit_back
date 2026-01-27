<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Code extends Model
{
    /** @use HasFactory<\Database\Factories\CodeFactory> */
    use HasFactory;

    protected $fillable = [
        'code',
        'status',
        'validity_days',
        // 'start_date',
        // 'end_date'
    ];


    public function users()
    {
        return $this->belongsToMany(User::class)->withTimestamps()->withPivot('status');
    }

    public function scopeSearch($query, $value)
    {
        return $query->where('code', 'like', "%{$value}%")
            ->orWhere('status', 'like', "%{$value}%");
    }

    public function isValid(): bool
    {
        $expireDate = $this->created_at->copy()->addDays($this->validity_days);
        return now()->isBefore($expireDate);
    }
}
