<?php

namespace App\Http\Requests\Exercise;

use Illuminate\Foundation\Http\FormRequest;

class StoreExerciseRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|array',
            'description.rounds' => 'nullable|numeric',
            'description.repeats' => 'nullable|array',
            'description.repeats.*' => 'nullable|numeric',
            'description.explain' => 'nullable|string',
            'link' => 'nullable|required_without:link_file|url',
            'link_file' => 'nullable|required_without:link|file|mimes:pdf,doc,docx,mp4,jpg,jpeg,png|max:20480', // adjust mimes and size as needed
        ];
    }
} 