<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MealResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'type' => (int)$this->type,
            'link' => $this->link,
            'dietitian_id' => $this->dietitian_id,
            'ingredients' => MealIngredientResource::collection($this->whenLoaded('mealIngredients')),
            'created_at' => $this->created_at->format('Y-m-d'),
        ];
    }
}
