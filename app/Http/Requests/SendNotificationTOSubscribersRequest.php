<?php

namespace App\Http\Requests;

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
            'title' => ['required','string','max:255'],
            'body' => ['required','string'],
            'subscribers_ids' => ['required_without:send_to_all','array'],
            'subscribers_ids.*' => ['exists:subscriptions,user_id',function($attribute,$value,$fail){
                if(!user()->subscriptions()->where('user_id',$value)->exists())
                    $fail('you don\'t have permission');
            }],
            'send_to_all' => ['nullable','boolean'],
            'data' => ['nullable','array'],
        ];
    }
}
