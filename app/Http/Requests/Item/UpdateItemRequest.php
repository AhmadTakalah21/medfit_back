<?php

namespace App\Http\Requests\Item;

use Illuminate\Foundation\Http\FormRequest;

class UpdateItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'array'],
            'description' => ['nullable', 'array'],
            'name.en' => ['sometimes', 'string'],
            'name.ar' => ['sometimes', 'string'],
            'description.en' => ['nullable', 'string', 'max:1200'],
            'description.ar' => ['nullable', 'string', 'max:1200'],
            'image' => ['sometimes', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            'price' => ['sometimes', 'min:1', 'numeric'],
            'link' => ['sometimes', 'url'],
            'level_id' => ['sometimes', 'exists:levels,id'],
        ];
    }
}
