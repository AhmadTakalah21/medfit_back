<?php

namespace App\Http\Requests\Item;

use Illuminate\Foundation\Http\FormRequest;

class StoreItemRequest extends FormRequest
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
            'name' => ['required', 'array'],
            'name.en' => ['required', 'string'],
            'name.ar' => ['required', 'string'],
            'description' => ['nullable', 'array'],
            'description.en' => ['nullable', 'string', 'max:1200'],
            'description.ar' => ['nullable', 'string', 'max:1200'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            'link' => ['nullable', 'url'],
            'price' => ['required', 'min:1', 'numeric'],
            'level_id' => ['required', 'exists:levels,id'],
        ];
    }
}
