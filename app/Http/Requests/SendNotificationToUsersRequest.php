<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SendNotificationToUsersRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'is_all' => ['nullable', 'boolean'],
            'userIds' => [
                'required_if:is_all,false',
                'array',
                'min:1',
                Rule::prohibitedIf(filter_var($this->input('is_all'), FILTER_VALIDATE_BOOLEAN)),
            ],
            'userIds.*' => [
                'exists:users,id',
                Rule::requiredIf(!filter_var($this->input('is_all'), FILTER_VALIDATE_BOOLEAN)),
            ],
            'title' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'image' => ['nullable', 'file', 'image', 'max:5120'],
            'time' => 'nullable', //This should be **LOCAL TIME** in the user's timezone
            'tz' => 'nullable' //  Offset for that local time (UTC+3)
        ];
    }


    public function messages(): array
    {
        return [
            'userIds.required_if' => 'User IDs are required when not sending to all users.',
            'userIds.prohibited' => 'User IDs should not be provided when sending to all users.',
            'userIds.*.exists' => 'One or more user IDs are invalid.',
        ];
    }
}
