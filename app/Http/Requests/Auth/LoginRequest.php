<?php

namespace App\Http\Requests\Auth;

use App\Enums\CodeStatusEnum;
use App\Enums\CodeUserStatusEnum;
use App\Enums\UserStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;

class LoginRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => ['required', 'min:8'],
            'fcm_token' => ['nullable'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function (Validator $validator) {
            $user = \App\Models\User::where('email', $this->input('email'))->first();

            if (!$user) return;

            if ($user->roles->pluck('name')->contains('user')) {

                $now = now()->toDateTimeString();

                $hasValidCode = DB::table('code_user')
                    ->join('codes', 'code_user.code_id', '=', 'codes.id')
                    ->where('code_user.user_id', $user->id)
                    ->where('code_user.status', CodeUserStatusEnum::ACTIVE->value)
                    ->where('codes.status', CodeStatusEnum::ACTIVE->value)
                    ->whereRaw('DATE_ADD(code_user.created_at, INTERVAL codes.validity_days DAY) > ?', [$now])
                    ->exists();

                if (!$hasValidCode) {
                    $validator->errors()->add('code', __('validation.required', ['attribute' => 'Code']));
                }

                if ($user->status == UserStatusEnum::INACTIVE->value) {
                    $validator->errors()->add('user', __('exception.user_invalid'));
                }
            }
        });
    }
}
