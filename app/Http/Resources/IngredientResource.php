<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IngredientResource extends JsonResource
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
            'name' => $this->name,
            'unit' => (int)$this->unit->value,
            'calories' => $this->calories,
            'carbs' => $this->carbs,
            'proteins' => $this->proteins,
            'dietitian_id' => $this->dietitian_id,
        ];
    }
}
