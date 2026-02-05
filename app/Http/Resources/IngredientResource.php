<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Log;

class IngredientResource extends JsonResource
{
    public $quantity;

    public function __construct($resource, $quantity = null)
    {
        parent::__construct($resource);
        $this->quantity = $quantity;
    }

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        Log::info($this->quantity);
        return [
            'id' => $this->id,
            'name' => $this->name,
            'unit' => (int)$this->unit->value,
            'calories' => (string)($this->calories),
            'carbs' => (string)($this->carbs),
            'proteins' => (string)($this->proteins),
            'dietitian_id' => $this->dietitian_id,
        ];
    }
}
