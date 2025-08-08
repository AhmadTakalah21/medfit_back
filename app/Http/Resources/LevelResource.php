<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LevelResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this['id'],        
            'name' => $this['name'],
            'type' => (int)$this['type'],
            'description' => $this['description'],
            'image' => $this['image'] ? baseUrl($this['image']) : null,
            'time' => $this->time ?? null,
        ];
    }
}
