<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserInformationRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'gender' => ['required', 'string', 'in:male,female'],
            'birthday' => ['nullable', 'date', 'before:now'],
            // 'age' => ['required', 'integer', 'min:1', 'max:120'],
            'weight' => ['required', 'integer', 'min:1', 'max:500'],
            'length' => ['required', 'integer', 'min:30', 'max:300'],
            'chronic_diseases' => ['nullable', 'string', 'max:1000'],
            'waist_circumference' => ['nullable', 'numeric', 'min:10', 'max:200'],
            'chest' => ['nullable', 'numeric', 'min:10', 'max:200'],
            'shoulder' => ['nullable', 'numeric', 'min:10', 'max:200'],
            'thigh_circumference' => ['nullable', 'numeric', 'min:10', 'max:200'],
            'forearm_circumference' => ['nullable', 'numeric', 'min:10', 'max:200'],
            'is_in_gym' => ['boolean', 'nullable'],
            'train_problems' => ['nullable', 'string']
        ];
    }
}
