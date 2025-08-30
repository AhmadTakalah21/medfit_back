<?php

namespace App\Http\Requests\Guideline;

use Illuminate\Foundation\Http\FormRequest;

class StoreGuidelineRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }



    public function rules(): array
    {
        return [
            'title' => ['required', 'array'],
            'title.*' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'array'],
            'description.*' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
            'sort' => ['nullable', 'integer'],
            'link' => ['nullable' , 'string'],
        ];
    }
}
