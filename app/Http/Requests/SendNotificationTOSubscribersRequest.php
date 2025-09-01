<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;

class SendNotificationTOSubscribersRequest extends FormRequest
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
            'is_all' => ['required', 'boolean'],
            'userIds' => [
                'required_if:is_all,false',
                'array',
                'min:1',
                Rule::prohibitedIf(filter_var($this->input('is_all'), FILTER_VALIDATE_BOOLEAN)),
            ],
            'userIds.*' => [
                'exists:users,id',
                Rule::requiredIf(!filter_var($this->input('is_all'), FILTER_VALIDATE_BOOLEAN)),
                function ($attribute, $value, $fail) {
                    $user = User::query()->find(Auth::user()->id);

                    $subRelation = match ($user->getRoleNames()->first()) {
                        'coach' => $user->coachSubscriptions(),
                        'doctor' => $user->doctorSubscriptions(),
                        'psychologist' => $user->psychologistSubscriptions(),
                        'dietitian' => $user->dietitianSubscriptions(),
                    };

                    if (!$subRelation->where('user_id', $value)->exists())
                        $fail('you don\'t have permission');
                }
            ],
            'title' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'image' => ['nullable', 'file', 'image', 'max:5120'],
            'time' => 'nullable', //This should be **LOCAL TIME** in the user's timezone
            'tz' => 'nullable'  //  Offset for that local time (UTC+3)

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
