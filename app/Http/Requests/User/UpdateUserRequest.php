<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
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
        $user = user();
        if (!$user->hasRole('user')) {
            return [
                'name' => ['nullable', 'filled'],
                'email' => ['nullable', 'filled', Rule::unique('users', 'email')],
                'password' => ['nullable', 'filled', 'min:8'],
                'phone' =>  ['nullable', 'filled', Rule::unique('users', 'phone'), 'regex:/^\+?[0-9]{10,15}$/'],
                'role' => ['nullable', 'filled', 'exists:roles,name']
            ];
        } else {
            return [
                'name' => ['nullable', 'filled'],
                'phone' =>  ['nullable', 'filled', Rule::unique('users', 'phone')->ignore($user->id), 'regex:/^\+?[0-9]{10,15}$/'],
                'image' => ['nullable', 'filled', 'image'],
            ];
        }
    }
}
