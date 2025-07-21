<?php

namespace App\Http\Requests\Ingredient;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\UnitEnum;
use Illuminate\Validation\Rule;

class StoreIngredientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'unit' => ['required', Rule::enum(UnitEnum::class)],
            'calories' => 'required|numeric|min:0',
            'carbs' => 'required|numeric|min:0',
            'proteins' => 'required|numeric|min:0',
        ];
    }
}
