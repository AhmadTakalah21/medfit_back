<?php

namespace App\Http\Requests\Report;

use Illuminate\Foundation\Http\FormRequest;

class AddReportRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'health' => ['nullable', 'string'],
            'psychology' => ['nullable', 'string'],
            'behavior' => ['nullable', 'string'],
            'plans_count' => ['nullable', 'integer'],
        ];
    }
}
