<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class AssignExercisePlansRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'users' => 'required|array',
            'users.*' => 'exists:users,id',
            'plan_id' => 'required|exists:exercise_plans,id',
        ];
    }
} 