<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionResource extends JsonResource
{
    public function toArray(Request $request): array
    {

        if ($request->route()->getName() == 'v1.admin.users.index') {
            return [
                'id' => $this->id,
                'status' => $this->status,
                'coach' => $this->coach ? new UserResource($this->coach) : null,
                'dietitian' => $this->dietitian ? new UserResource($this->dietitian) : null,
                'psychologist' => $this->psychologist ? new UserResource($this->psychologist) : null,
                'doctor' => $this->doctor ? new UserResource($this->doctor) : null,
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
