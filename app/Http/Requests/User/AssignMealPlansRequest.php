<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class AssignMealPlansRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'users' => 'required|array|min:1',
            'users.*' => 'required|exists:users,id',
            'plan_id' => 'required|exists:meal_plans,id',
        ];
    }
}
