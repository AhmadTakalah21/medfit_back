<?php

namespace App\Http\Resources;

use App\Enums\CodeStatusEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CodeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'validity_days' => $this->validity_days,
            'status' => $this->status ?? CodeStatusEnum::ACTIVE->value,
        ];
    }
}
