<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SendNotificationToUsersRequest extends FormRequest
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
            'title' => ['required','string','max:255'],
            'body' => ['required','string'],
            'user_ids' => ['nullable','array'],
            'user_ids.*' => ['exists:users,id'],
            'send_to_all' => ['nullable','boolean'],
            'data' => ['nullable','array'],
        ];
    }
}
