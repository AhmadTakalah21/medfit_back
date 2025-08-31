<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AddPointsRequest extends FormRequest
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
        $user = Auth::user();

        $currentUserId = auth('sanctum')->id();

        $currentUserId = auth('sanctum')->id();

        // قاعدة الاشتراك الأساسية
        $subscriptionRule = Rule::exists('subscriptions', 'user_id');

        // إذا لم يكن المستخدم Admin نضيف شروط التحقق الإضافية
        if (! $user->hasRole('admin')) {
            $subscriptionRule = $subscriptionRule->where(function ($query) use ($currentUserId) {
                $query->where(function ($q) use ($currentUserId) {
                    $q->where('coach_id', $currentUserId)
                        ->orWhere('dietitian_id', $currentUserId)
                        ->orWhere('doctor_id', $currentUserId);
                });
            });
        }

        return [
            'subscribers'   => 'required|array',
            'subscribers.*' => [
                'required',
                'exists:users,id',
                $subscriptionRule,
            ],
            'points' => 'required|integer|min:1',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'subscribers.*.exists' => __('messages.one_or_more_selected_subscribers_do_not_exist_or_are_not_assigned_to_you'),
        ];
    }
}
