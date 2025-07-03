<?php

namespace App\Http\Requests\User;

use App\Enums\CodeStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        $now = now();
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'min:8', 'confirmed'],
            'code' => [
                'required',
                Rule::exists('codes', 'code')
                    ->where('status', CodeStatusEnum::ACTIVE->value)
                // ->where('start_date', '<=', $now)
                // ->where('end_date', '>=', $now),
            ],
            'role' => ['required', 'string', 'in:user,coach,dietitian'],

        ];
    }
}
