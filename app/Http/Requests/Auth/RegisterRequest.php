<?php

namespace App\Http\Requests\Auth;

use App\Enums\CodeStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'min:8', 'confirmed'],
            'phone' => ['nullable', Rule::unique('users', 'phone'), 'regex:/^\+?[0-9]{10,15}$/'],
            'code' => [
                'required',
                Rule::exists('codes', 'code')
                    ->where('status', CodeStatusEnum::ACTIVE->value)
            ],
            'fcm_token' => ['nullable', 'string'],
        ];
    }
}
