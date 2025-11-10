<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AssignSubscriberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'array', 'exists:users,id'],
            'user_id.*' => ['integer', 'exists:users,id'],
            'level_id' => ['required', 'integer', 'exists:levels,id'],
            'coach_id' => ['nullable', 'integer', 'exists:users,id'],
            'dietitian_id' => ['nullable', 'integer', 'exists:users,id'],
            'doctor_id' => ['nullable', 'integer', 'exists:users,id'],
            'psychologist_id' => ['nullable', 'integer', 'exists:users,id'],
            'status' => ['nullable', 'integer', 'in:0,1'], // 0 = inactive, 1 = active
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'User ID is required.',
            'user_id.integer' => 'User ID must be a number.',
            'user_id.exists' => 'Selected user does not exist.',
            'coach_id.integer' => 'Coach ID must be a number.',
            'coach_id.exists' => 'Selected coach does not exist.',
            'dietitian_id.integer' => 'Dietitian ID must be a number.',
            'dietitian_id.exists' => 'Selected dietitian does not exist.',
            'status.integer' => 'Status must be a number.',
            'status.in' => 'Status must be either 0 (inactive) or 1 (active).',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // At least one of coach_id or dietitian_id should be provided
            if (empty($this->coach_id) && empty($this->dietitian_id) && empty($this->psychologist_id)) {
                $validator->errors()->add('assignment', 'At least one coach or dietitian must be assigned.');
            }
        });
    }
}
