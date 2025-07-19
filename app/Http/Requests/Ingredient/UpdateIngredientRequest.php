<?php

namespace App\Http\Requests\Ingredient;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\UnitEnum;
use Illuminate\Validation\Rule;

class UpdateIngredientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255',
            'unit' => ['sometimes', Rule::enum(UnitEnum::class)],
            'calories' => 'sometimes|numeric|min:0',
            'carbs' => 'sometimes|numeric|min:0',
            'proteins' => 'sometimes|numeric|min:0',
        ];
    }
}
