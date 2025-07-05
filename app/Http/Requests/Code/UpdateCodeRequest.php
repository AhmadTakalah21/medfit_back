<?php

namespace App\Http\Requests\Code;

use App\Enums\CodeStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCodeRequest extends FormRequest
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
            'code' => ['sometimes', 'string', 'max:255', Rule::unique('codes')->ignore($this->route('code'))],
            'department_id' => ['sometimes', 'integer', 'exists:departments,id'],
            'status' => ['sometimes', 'string', Rule::in(CodeStatusEnum::values())],
            'start_date' => ['sometimes', 'date', 'after_or_equal:now', Rule::when($this->has('end_date'), ['before:end_date'])],
            'end_date' => ['sometimes', 'date', Rule::when($this->has('start_date'), ['after:start_date'])],
        ];
    }

    public function messages(): array
    {
        return [
            'code.unique' => 'This code already exists.',
            'code.max' => 'The code may not be greater than 255 characters.',
            'department_id.exists' => 'The selected department does not exist.',
            'start_date.after_or_equal' => 'The start date must be today or in the future.',
            'start_date.before' => 'The start date must be before the end date.',
            'end_date.after' => 'The end date must be after the start date.',
        ];
    }
}
