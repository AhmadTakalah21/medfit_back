<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserUserRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route()->parameters['user']->id;
        info($userId);
        return [
            'name'      => ['sometimes', 'string', 'max:255'],
            'email'     => ['sometimes', 'email', 'max:255', Rule::unique('users')->ignore($userId)],
            'password'  => ['sometimes', 'string', 'min:8'],
            'phone'     => ['sometimes', 'string', 'max:20', Rule::unique('users')->ignore($userId) . $this->route('update')],
            'gender'    => ['sometimes', 'in:male,female'],
            'birthday'  => ['sometimes', 'date'],
            'is_active' => ['sometimes', 'boolean'],
            'level_id'  => ['sometimes', 'exists:levels,id'],
            'status'    => ['sometimes', 'in:pending,active,inactive,expired,none'],
        ];
    }
}
