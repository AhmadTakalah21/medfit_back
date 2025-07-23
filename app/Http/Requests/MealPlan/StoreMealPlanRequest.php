<?php

namespace App\Http\Requests\MealPlan;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\WeekDayEnum;

class StoreMealPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'plan_days' => 'required|array|min:1',
            'plan_days.*.day' => 'required|in:' . implode(',', array_column(WeekDayEnum::cases(), 'value')),
            'plan_days.*.meals' => 'required|array|min:1',
            'plan_days.*.meals.*' => 'required|exists:meals,id',
        ];
    }
}
