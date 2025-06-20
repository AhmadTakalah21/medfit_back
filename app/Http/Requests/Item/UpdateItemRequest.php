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
            'price' => ['nullable', 'filled','min:1','numeric'],
            'name_en' => ['nullable', 'filled'],
            'name_ar' => ['nullable', 'filled'],
            'description_en' =>  ['nullable', 'filled','string','max:1200'],
            'description_ar' =>  ['nullable', 'filled','string','max:1200'],
            'image' => ['nullable'],
        ];
    }
}
