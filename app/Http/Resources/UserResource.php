<?php

namespace App\Http\Resources;

use App\Enums\UserStatusEnum;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\SubscriptionResource;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\User\UserInformationResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $medical_consultations_num = 0;
        if ($this->hasRole('user')) {
            $medical_consultations_num = $this->consultation->count();
        } else {
            $relation = $this->hasRole('psychologist')
                ? $this->psychologistConsultation
                : $this->doctorConsultation;

            if ($relation->count() > 0) {
                $medical_consultations_num = $relation->count();
            } else {
                $medical_consultations_num = 0;
            }
        }
        $code = $this->codes()->wherePivot('status', 'active')->first();
        return [
            'id' => $this['id'],
            'name' => $this['name'],
            'email' => $this['email'],
            'phone' => $this['phone'],
            'gender' => $this['gender'],
            'birthday' => $this['birthday'],
            'age' => round(Carbon::parse($this['birthday'])->diffInYears()) ?? 0,
            'level' => new LevelResource($this->level),
            'status' => UserStatusEnum::fromValue($this->status),
            'role' => $this->roles?->pluck('name')?->implode(', '),
            'information' => new UserInformationResource($this->whenLoaded('information')),
            'subscription' => new SubscriptionResource($this->whenLoaded('subscription')),
            'meal_plans' => MealPlanResource::collection($this->whenLoaded('mealPlans')),
            'created_at' => $this['created_at']?->toDateTimeString(),
            'total_points' => $this->total_points,
            'sum' => $this->when(
                $this->shouldShowSubscribersCount(),
                $this->getSubscribersCount()
            ),
            'medical_consultations' => $this->whenLoaded('consultation', function () {
                return $this->consultation->pluck('medical_consultation')->toArray();
            }),
            'medical_consultations_num' => $medical_consultations_num,
            'code' => $this->whenLoaded('codes', function () {
                return $this->codes->first()?->code;
            }),
            'subscription_end_date' => $this->whenLoaded('codes', function () {
                $code = $this->codes()->latest()->first();
                if (!$code) {
                    return null;
                }
                $startDate = $code->pivot?->created_at;
                $validityDays = $code->validity_days ?? 0;
                $endDate = Carbon::parse($startDate)->addDays($validityDays);
                return $endDate->format('Y-m-d H:i:s');
            }),
            'image' => $this->image,
        ];
    }

    private function getSubscribersCount(): int
    {
        return ($this->coach_subscriptions_count ?? 0)
            + ($this->doctor_subscriptions_count ?? 0)
            + ($this->dietitian_subscriptions_count ?? 0)
            + ($this->psychologist_subscriptions_count ?? 0);
    }

    private function shouldShowSubscribersCount(): bool
    {
        $roles = $this->roles?->pluck('name')?->toArray() ?? [];

        $isCoachOrDoctorOrDietitianOrPsychologist = count(array_intersect($roles, ['coach', 'doctor', 'dietitian', 'psychologist'])) > 0;

        return $this->getSubscribersCount() > 0 || $isCoachOrDoctorOrDietitianOrPsychologist;
    }
}
