<?php

namespace App\Http\Requests\MealPlan;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\WeekDayEnum;

class UpdateMealPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255',
            'plan_days' => 'sometimes|required|array|min:1',
            'plan_days.*.day' => 'required_with:plan_days|in:' . implode(',', array_column(WeekDayEnum::cases(), 'value')),
            'plan_days.*.meals' => 'required_with:plan_days|array|min:1',
            'plan_days.*.meals.*' => 'required_with:plan_days.*.meals|exists:meals,id',
        ];
    }
}
