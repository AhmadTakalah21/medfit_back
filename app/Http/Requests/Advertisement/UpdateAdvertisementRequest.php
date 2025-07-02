<?php

namespace App\Http\Requests\Advertisement;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAdvertisementRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'array'],
            'description' => ['nullable', 'array'],
            'title.en' => ['sometimes', 'string'],
            'title.ar' => ['sometimes', 'string'],
            'description.en' => ['nullable', 'string', 'max:1200'],
            'description.ar' => ['nullable', 'string', 'max:1200'],
            'image' => ['sometimes', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            'type' => ['sometimes', 'string', 'in:ad,offer'],
            'end_date' => ['sometimes', 'date', 'after:start_date'],
        ];
    }
}
