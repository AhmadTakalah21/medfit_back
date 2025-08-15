<?php

namespace App\Http\Requests\Auth;

use App\Enums\CodeStatusEnum;
use App\Enums\CodeUserStatusEnum;
use App\Enums\UserStatusEnum;
use App\Models\CodeUser;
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

                // المحاولة الأولى للتحقق من وجود كود صالح
                $hasValidCode = DB::table('code_user')
                    ->join('codes', 'code_user.code_id', '=', 'codes.id')
                    ->where('code_user.user_id', $user->id)
                    ->where('code_user.status', CodeUserStatusEnum::ACTIVE->value)
                    ->where('codes.status', CodeStatusEnum::ACTIVE->value)
                    ->whereRaw('DATE_ADD(code_user.created_at, INTERVAL codes.validity_days DAY) > ?', [$now])
                    ->exists();

                if (!$hasValidCode) {

                    DB::table('code_user')
                        ->where('user_id', $user->id)
                        ->where('status', CodeUserStatusEnum::ACTIVE->value)
                        ->update([
                            'status' => CodeUserStatusEnum::EXPIRED->value,
                            'updated_at' => now(),
                        ]);
                    if ($this->filled('code')) {
                        $code = \App\Models\Code::where('code', $this->input('code'))
                            ->where('status', CodeStatusEnum::ACTIVE->value)
                            ->first();

                        if ($code) {
                            // تحقق إذا كان الكود موجود مسبقاً لهذا المستخدم
                            $alreadyExists = \App\Models\CodeUser::where('user_id', $user->id)
                                ->where('code_id', $code->id)
                                ->exists();

                            if (!$alreadyExists) {
                                CodeUser::create([
                                    'user_id' => $user->id,
                                    'code_id' => $code->id,
                                    'status' => CodeUserStatusEnum::ACTIVE->value,
                                    'created_at' => now(),
                                ]);
                            } else {
                                $validator->errors()->add('code', __('messages.code_already_exists'));
                                return;
                            }

                            // إعادة التحقق مرة أخرى
                            $hasValidCode = DB::table('code_user')
                                ->join('codes', 'code_user.code_id', '=', 'codes.id')
                                ->where('code_user.user_id', $user->id)
                                ->where('code_user.status', CodeUserStatusEnum::ACTIVE->value)
                                ->where('codes.status', CodeStatusEnum::ACTIVE->value)
                                ->whereRaw('DATE_ADD(code_user.created_at, INTERVAL codes.validity_days DAY) > ?', [$now])
                                ->exists();
                        }
                    }


                    // إذا لا يزال لا يوجد كود صالح بعد المحاولة الثانية
                    if (!$hasValidCode) {
                        $validator->errors()->add('code', __('messages.subscription_has_expired'));
                    }
                }

                // تحقق من حالة المستخدم
                if ($user->status == UserStatusEnum::INACTIVE->value) {
                    $validator->errors()->add('user', __('exception.user_invalid'));
                }
            }
        });
    }
}
