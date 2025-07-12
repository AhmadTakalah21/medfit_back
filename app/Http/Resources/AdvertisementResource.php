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
        $user = user();
        $isAdmin = $user && $user->roles->pluck('name')->implode(', ') == 'admin';

        if ($isAdmin) {
            // إرجاع جميع الترجمات لكل حقل
            $translations = $this->translations->groupBy('locale');
            $titles = [];
            $descriptions = [];
            foreach ($translations as $locale => $trans) {
                $titles[$locale] = $trans->first()->title;
                $descriptions[$locale] = $trans->first()->description;
            }
            $data = [
                'id' => $this->id,
                'title' => $titles,
                'description' => $descriptions,
                'type' => $this->getType(),
                'image_path' => baseUrl($this->image_path),
                'start_date' => $this->start_date,
                'end_date' => $this->end_date,
                'created_at' => $this->created_at->toDateTimeString(),
            ];
        } else {
            $data = [
                'id' => $this->id,
                'title' => $this->currentTranslation?->title,
                'description' => $this->currentTranslation?->description,
                'type' => $this->getType(),
                'image_path' => baseUrl($this->image_path),
                'start_date' => $this->start_date,
                'end_date' => $this->end_date,
                'created_at' => $this->created_at->toDateTimeString(),
            ];
        }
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
