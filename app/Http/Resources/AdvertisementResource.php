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
        $data = [
            'id' => $this->id,
            'type' => (int)$this->type,
            'image_path' => baseUrl($this->image_path),
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'created_at' => $this->created_at->toDateTimeString(),
        ];
        // if ($isAdmin) {
            $translations = $this->translations->groupBy('locale');
            $titles = [];
            $descriptions = [];
            foreach ($translations as $locale => $trans) {
                $titles[$locale] = $trans->first()->title;
                $descriptions[$locale] = $trans->first()->description;
            }
            $data['title'] = $titles;
            $data['description'] = $descriptions;
        // } else {
        //     $data['title'] = $this->currentTranslation?->title;
        //     $data['description'] = $this->currentTranslation?->description;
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
