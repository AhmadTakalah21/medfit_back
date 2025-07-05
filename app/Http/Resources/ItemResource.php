<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemResource extends JsonResource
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
            'name' => $this->currentTranslation?->name,
            'description' => $this->currentTranslation?->description,
            'price' => $this->price,
            'link' => $this->link,
            'level' => new LevelResource($this->level),
            'image_path' => baseUrl($this->image_path),
        ];
    }
}
