<?php

namespace App\Http\Requests\Advertisement;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAdvertisementRequest extends FormRequest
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
            'title_en' => ['nullable', 'filled'],
            'title_ar' => ['nullable', 'filled'],
            'description_en' =>  ['nullable', 'filled', 'string', 'max:1200'],
            'description_ar' =>  ['nullable', 'filled', 'string', 'max:1200'],
            'start_date' => ['nullable', 'filled', 'date', 'before:end_date'],
            'end_date' => ['nullable', 'filled', 'date', 'after:start_date'],
        ];
    }
}
