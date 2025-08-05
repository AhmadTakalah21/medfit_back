<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionResource extends JsonResource
{
    public function toArray(Request $request): array
    {

        if($request->route()->getName() == 'v1.admin.users.index'){
            return [
                'id' => $this->id,
                'status' => $this->status,
                'coach' => $this->coach ? $this->coach->name : null,
                'dietitian' => $this->dietitian ? $this->dietitian->name : null,
            ];
        }

        return [
            'id' => $this->id,
            'user' => new UserResource($this->user),
            'coach' => $this->coach ? new UserResource($this->coach) : null,
            'status' => $this->status,
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
} 