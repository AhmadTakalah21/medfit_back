<?php

namespace App\Services;

use App\Models\MealPlan;
use App\Models\MealPlanDay;
use Illuminate\Support\Facades\Auth;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class MealPlanService
{
    public function list(array $filters = [])
    {
        $query = QueryBuilder::for(MealPlan::class)
            ->allowedFilters([
                AllowedFilter::scope('search'),
            ])
            ->where('dietitian_id', Auth::id());

        return $query->with('mealPlanDays.meals')->paginate($filters['per_page'] ?? 15);
    }

    public function create(array $data): MealPlan
    {
        $planDays = $data['plan_days'] ?? [];
        unset($data['plan_days']);
        $data['dietitian_id'] = Auth::id();
        $mealPlan = MealPlan::create($data);
        $this->syncPlanDays($mealPlan, $planDays);

        $this->notifySubscribersAboutMealPlan($mealPlan);

        return $mealPlan->fresh(['mealPlanDays.meals']);
    }

    public function update(MealPlan $mealPlan, array $data): MealPlan
    {
        $planDays = $data['plan_days'] ?? null;
        unset($data['plan_days']);
        $mealPlan->update($data);
        if ($planDays !== null) {
            $this->syncPlanDays($mealPlan, $planDays);
        }
        return $mealPlan->fresh(['mealPlanDays.meals']);
    }

    public function delete(MealPlan $mealPlan): void
    {
        $mealPlan->delete();
    }

    public function find(int $id): ?MealPlan
    {
        return MealPlan::with(['mealPlanDays.meals'])->findOrFail($id);
    }

    protected function syncPlanDays(MealPlan $mealPlan, array $planDays)
    {
        $mealPlan->mealPlanDays()->delete();
        foreach ($planDays as $planDay) {
            $day = $mealPlan->mealPlanDays()->create([
                'day' => $planDay['day'],
            ]);
            if (!empty($planDay['meals'])) {
                $day->meals()->sync($planDay['meals']);
            }
        }
    }

    protected function notifySubscribersAboutMealPlan(MealPlan $mealPlan)
    {
       

        $dietitian=user();

        $subscribers = $dietitian->dietitianSubscriptions()
        ->with('user')
        ->get()
        ->pluck('user')
        ->filter();

        if ($subscribers->isNotEmpty()) {
            $notificationData = [
                'title' => 'New Meal Plan Created',
                'message' => "{$dietitian->name} has created a new meal plan ",
                'imageUrl' => null,
                'data' => [
                    'type' => 'meal_plan_created',
                    'meal_plan_id' => $mealPlan->id,
                    'dietitian_id' => $dietitian->id,
                ],
            ];
            
            app(NotificationService::class)->dispatchNotifications(
                $subscribers,  
                $notificationData
            );
        }
        
    }
}
