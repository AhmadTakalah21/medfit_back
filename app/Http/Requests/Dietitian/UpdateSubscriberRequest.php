<?php

namespace App\Http\Requests\Dietitian;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSubscriberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // 'name' => ['nullable', 'string', 'max:255'],
            // 'phone' => ['nullable', 'string', 'regex:/^\+?[0-9]{10,15}$/'],
            // 'age' => ['nullable', 'integer', 'min:1', 'max:120'],
            'weight' => ['nullable', 'integer', 'min:1', 'max:500'],
            'length' => ['nullable', 'integer', 'min:30', 'max:300'],
            'chronic_diseases' => ['nullable', 'string', 'max:1000'],
            'waist_circumference' => ['nullable', 'numeric', 'min:10', 'max:200'],
            'chest' => ['nullable', 'numeric', 'min:10', 'max:200'],
            'shoulder' => ['nullable', 'numeric', 'min:10', 'max:200'],
            'thigh_circumference' => ['nullable', 'numeric', 'min:10', 'max:200'],
            'forearm_circumference' => ['nullable', 'numeric', 'min:10', 'max:200'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.string' => 'Name must be a string.',
            'name.max' => 'Name cannot exceed 255 characters.',
            'phone.regex' => 'Phone number format is invalid.',
            'age.integer' => 'Age must be a number.',
            'age.min' => 'Age must be at least 1.',
            'age.max' => 'Age cannot exceed 120.',
            'weight.integer' => 'Weight must be a number.',
            'weight.min' => 'Weight must be at least 1.',
            'weight.max' => 'Weight cannot exceed 500.',
            'length.integer' => 'Length must be a number.',
            'length.min' => 'Length must be at least 30.',
            'length.max' => 'Length cannot exceed 300.',
            'chronic_diseases.max' => 'Chronic diseases description cannot exceed 1000 characters.',
            'waist_circumference.numeric' => 'Waist circumference must be a number.',
            'waist_circumference.min' => 'Waist circumference must be at least 10.',
            'waist_circumference.max' => 'Waist circumference cannot exceed 200.',
            'chest.numeric' => 'Chest measurement must be a number.',
            'chest.min' => 'Chest measurement must be at least 10.',
            'chest.max' => 'Chest measurement cannot exceed 200.',
            'shoulder.numeric' => 'Shoulder measurement must be a number.',
            'shoulder.min' => 'Shoulder measurement must be at least 10.',
            'shoulder.max' => 'Shoulder measurement cannot exceed 200.',
            'thigh_circumference.numeric' => 'Thigh circumference must be a number.',
            'thigh_circumference.min' => 'Thigh circumference must be at least 10.',
            'thigh_circumference.max' => 'Thigh circumference cannot exceed 200.',
            'forearm_circumference.numeric' => 'Forearm circumference must be a number.',
            'forearm_circumference.min' => 'Forearm circumference must be at least 10.',
            'forearm_circumference.max' => 'Forearm circumference cannot exceed 200.',
        ];
    }
} 