<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserUserRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'      => ['sometimes', 'string', 'max:255'],
            'email'     => ['sometimes', 'email', 'max:255', 'unique:users,email,'  . $this->route('customer')],
            'password'  => ['sometimes', 'string', 'min:8'],
            'phone'     => ['sometimes', 'string', 'max:20', 'unique:users,phone,' . $this->route('customer')],
            'gender'    => ['sometimes', 'in:male,female'],
            'birthday'  => ['sometimes', 'date'],
            'is_active' => ['sometimes', 'boolean'],
            'level_id'  => ['sometimes', 'exists:levels,id'],
            'status'    => ['sometimes', 'in:pending,active,inactive,expired,none'],
        ];
    }
}
