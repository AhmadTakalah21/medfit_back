<?php

namespace App\Http\Resources\Notification;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\App;
use phpDocumentor\Reflection\Types\Parent_;
use Stichoza\GoogleTranslate\GoogleTranslate;

class NotificationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $user = user();

        return [
            'id'  => $this->id,
            'title'  => $this->title,
            'message'  => $this->message,
            'data'  => $this->data,
            'sender_id'  => $this->sender_id,
            'receiver_id'  => $this->receiver_id,
            'send_at'  => $this->send_at,
            'is_sent'  => $this->is_sent,
            'image' => $this->image_url,
            'received' =>  $this->receiver_id == $user->id ? 1 : 0,
            'read_at' => $this->read_at,
            'created_at'  => $this->created_at,
        ];
        //
    }
}
