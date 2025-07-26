<?php

namespace App\Http\Requests\ExercisePlan;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\WeekDayEnum;

class StoreExercisePlanRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'plan_days' => 'required|array|min:1',
            'plan_days.*.day' => 'required|in:' . implode(',', array_column(WeekDayEnum::cases(), 'value')),
            'plan_days.*.exercises' => 'required|array|min:1',
            'plan_days.*.exercises.*' => 'required|exists:exercises,id',
        ];
    }
} 