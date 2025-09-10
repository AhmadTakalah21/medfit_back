<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LoginResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $extra = 'false';

        $data = [
            'id' => $this->id,
            'email' => $this->email,
            'name' => $this->name,
            'token' => $this->token,
            'phone' => $this->phone,
            'status' => $this->status,
            'role' => $this->roles->pluck('name')->implode(', '),
            'v1' => $extra === true,
        ];
        return $data;
    }
}
