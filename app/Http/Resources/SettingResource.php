<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'app_url_android' => $this->app_url_android,
            'app_url_ios' => $this->app_url_ios,
            'email' => $this->email,
            'support_phone_number' => $this->support_phone_number,
            'psychological_support_number' => $this->psychological_support_number

        ];
    }
}
