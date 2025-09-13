<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationTranslation extends Model
{
    protected $fillable = [
        'locale',
        'title',
        'message',
        'notification_id',
    ];

    public function Notification(): BelongsTo
    {
        return $this->belongsTo(Notification::class, 'notification_id');
    }
}
