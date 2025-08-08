<?php

namespace App\Http\Resources;

use App\Models\UserItem;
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

        $data = [
            'id' => $this->id,
            'price' => (float)$this->price,
            // 'link' => $this->link,
            'level' => new LevelResource($this->level),
            'image_path' => baseUrl($this->image_path),
        ];
        $isUser = $user && $user->roles->pluck('name')->implode(', ') == 'user';
        if ($isUser) {
            $data['link'] = UserItem::where('item_id', $this->id)->where('user_id', $user->id)->exists() ? $this->link : null;
        } else {
            $data['link'] = $this->link;
        }

        // if ($isAdmin) {
        $translations = $this->translations->groupBy('locale');
        $names = [];
        $descriptions = [];
        foreach ($translations as $locale => $trans) {
            $names[$locale] = $trans->first()->name;
            $descriptions[$locale] = $trans->first()->description;
        }
        $data['name'] = $names;
        $data['description'] = $descriptions;
        // } else {
        //     $data['name'] = $this->currentTranslation?->name;
        //     $data['description'] = $this->currentTranslation?->description;
        // }
        return $data;
    }
}
