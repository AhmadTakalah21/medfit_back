<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;

class Notification extends Model implements TranslatableContract
{
    use Translatable;
    /** @use HasFactory<\Database\Factories\NotificationFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'message',
        'data',
        'sender_id',
        'receiver_id',
        'is_sent',
        'send_at',
        'timezone_offset',
        'image_url',
        'read_at'
    ];


    protected $casts = [
        'data' => 'array'
    ];

    public $translatedAttributes = ['title', 'message'];

    public function translations(): HasMany
    {
        return $this->hasMany(NotificationTranslation::class, 'notification_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
}
