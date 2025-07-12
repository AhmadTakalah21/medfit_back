<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdvertisementResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        dd($this->translations->title);
        $data = [
            'id' => $this->id,
            // 'title' => $this->currentTranslation?->title,
            // 'description' => $this->currentTranslation?->description,
            'type' => $this->getType(),
            'image_path' => baseUrl($this->image_path),
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'created_at' => $this->created_at->toDateTimeString(),
        ];
        // if (user()->roles->pluck('name')->implode(', ') == 'admin') {
        // $data['title'] = $this->translations
        // }
        return $data;
    }
    private function getType()
    {
        return match ($this->type) {
            'ad' => 1,
            'offer' => 2,
        };
    }
}
