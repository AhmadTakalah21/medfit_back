<?php

namespace App\Http\Requests\ExercisePlan;

use Illuminate\Foundation\Http\FormRequest;

class UpdateExercisePlanRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'sometimes|required|string|max:255',
            'plan_days' => 'sometimes|array',
            'plan_days.*.day' => 'required_with:plan_days|string|max:255',
            'plan_days.*.exercises' => 'required_with:plan_days|array',
            'plan_days.*.exercises.*' => 'exists:exercises,id',
        ];
    }
} 