<?php

namespace App\Http\Resources\Guidline;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GuidelineResource extends JsonResource
{

    // return [
    //     'id' => $this->id,
    //     'is_active' => $this->is_active,
    //     'sort' => $this->sort,
    //     'title' => $this->getTranslations('title'),
    //     'description' => $this->getTranslations('description'),
    //     'created_at' => $this->created_at?->toDateTimeString(),
    //     'updated_at' => $this->updated_at?->toDateTimeString(),
    // ];
    public function toArray(Request $request): array
    {
        $user = user();
        $isAdmin = $user && $user->roles->pluck('name')->implode(', ') == 'admin';
        $data = [
            'id' => $this->id,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at?->toDateTimeString(),
            'link' => $this->link,
        ];
        // if ($isAdmin) {
        $translations = $this->translations->groupBy('locale');
        $names = [];
        $descriptions = [];
        foreach ($translations as $locale => $trans) {
            $names[$locale] = $trans->first()->title;
            $descriptions[$locale] = $trans->first()->description;
        }
        $data['title'] = $names;
        $data['description'] = $descriptions;
        // } else {
        //     $data['name'] = $this->currentTranslation?->name;
        //     $data['description'] = $this->currentTranslation?->description;
        // }
        return $data;
    }
}
