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
        $user = user();
        $isAdmin = $user && $user->roles->pluck('name')->implode(', ') == 'admin';
        $data = [
            'id' => $this->id,
            'price' => (float)$this->price,
            'link' => $this->link,
            'level' => new LevelResource($this->level),
            'image_path' => baseUrl($this->image_path),
        ];
        // if ($isAdmin) {
        //     $translations = $this->translations->groupBy('locale');
        //     $names = [];
        //     $descriptions = [];
        //     foreach ($translations as $locale => $trans) {
        //         $names[$locale] = $trans->first()->name;
        //         $descriptions[$locale] = $trans->first()->description;
        //     }
        //     $data['name'] = $names;
        //     $data['description'] = $descriptions;
        // } else {
            $data['name'] = $this->currentTranslation?->name;
            $data['description'] = $this->currentTranslation?->description;
        // }
        return $data;
    }
}
