<?php

namespace App\Services;

use App\Models\ExercisePlan;
use App\Models\ExercisePlanDay;
use Illuminate\Support\Facades\Auth;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class ExercisePlanService
{
    public function list(array $filters = [])
    {
        $query = QueryBuilder::for(ExercisePlan::class)
            ->allowedFilters([
                AllowedFilter::scope('search'),
            ])
            ->where('coach_id', Auth::id());

        return $query->with('exercisePlanDays.exercises')->paginate($filters['per_page'] ?? 15);
    }

    public function create(array $data): ExercisePlan
    {
        $planDays = $data['plan_days'] ?? [];
        unset($data['plan_days']);
        $data['coach_id'] = Auth::id();
        $exercisePlan = ExercisePlan::create($data);
        $this->syncPlanDays($exercisePlan, $planDays);
        return $exercisePlan->fresh(['exercisePlanDays.exercises']);
    }

    public function update(ExercisePlan $exercisePlan, array $data): ExercisePlan
    {
        $planDays = $data['plan_days'] ?? null;
        unset($data['plan_days']);
        $exercisePlan->update($data);
        if ($planDays !== null) {
            $this->syncPlanDays($exercisePlan, $planDays);
        }
        return $exercisePlan->fresh(['exercisePlanDays.exercises']);
    }

    public function delete(ExercisePlan $exercisePlan): void
    {
        $exercisePlan->delete();
    }

    public function find(int $id): ?ExercisePlan
    {
        return ExercisePlan::with(['exercisePlanDays.exercises'])->findOrFail($id);
    }

    protected function syncPlanDays(ExercisePlan $exercisePlan, array $planDays)
    {
        $exercisePlan->exercisePlanDays()->delete();
        foreach ($planDays as $planDay) {
            $day = $exercisePlan->exercisePlanDays()->create([
                'day' => $planDay['day'],
            ]);
            if (!empty($planDay['exercises'])) {
                $day->exercises()->sync($planDay['exercises']);
            }
        }
    }
} 