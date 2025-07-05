<?php

namespace App\Http\Requests\Code;

use App\Enums\CodeStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCodeRequest extends FormRequest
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
            'code' => ['required', 'string', 'max:255', 'unique:codes,code'],
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'status' => ['nullable', 'string', Rule::in(CodeStatusEnum::values())],
            'start_date' => ['required', 'date', 'after_or_equal:now', 'before:end_date'],
            'end_date' => ['required', 'date', 'after:start_date'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'The code field is required.',
            'code.unique' => 'This code already exists.',
            'code.max' => 'The code may not be greater than 255 characters.',
            'department_id.required' => 'The department is required.',
            'department_id.exists' => 'The selected department does not exist.',
            'start_date.required' => 'The start date is required.',
            'start_date.after_or_equal' => 'The start date must be today or in the future.',
            'start_date.before' => 'The start date must be before the end date.',
            'end_date.required' => 'The end date is required.',
            'end_date.after' => 'The end date must be after the start date.',
        ];
    }

}
