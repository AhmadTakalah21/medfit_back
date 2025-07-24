<?php

namespace App\Http\Requests\Meal;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\MealTypeEnum;

class StoreMealRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:' . implode(',', array_column(MealTypeEnum::cases(), 'value')),
            // Accept either a URL or a file for link
            'link' => 'nullable|required_without:link_file|url',
            'link_file' => 'nullable|required_without:link|file|mimes:pdf,doc,docx,mp4,jpg,jpeg,png|max:20480', // adjust mimes and size as needed
            'ingredients' => 'required|array',
            'ingredients.*.ingredient_id' => 'required|exists:ingredients,id',
            'ingredients.*.quantity' => 'required|numeric|min:0.01',
        ];
    }
}
