<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingRequest extends FormRequest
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
            'name' => ['sometimes', 'string', 'max:255'],
            'app_url_android' => ['nullable', 'string', 'max:255'],
            'app_url_ios' => ['nullable', 'string', 'max:255'],
            'email' => ['sometimes', 'email'],
            'support_phone_number' => ['sometimes', 'string', 'max:255'],
            'psychological_support_number' =>  ['sometimes', 'string', 'max:255']
        ];
    }
}
