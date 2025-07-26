<?php

namespace App\Services;

use App\Models\Exercise;
use Illuminate\Support\Facades\Auth;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class ExerciseService
{
    public function list(array $filters = [])
    {
        $query = QueryBuilder::for(Exercise::class)
            ->allowedFilters([
                AllowedFilter::scope('search'),
                AllowedFilter::exact('type'),
            ])
            ->where('coach_id', Auth::id());

        return $query->paginate($filters['per_page'] ?? 15);
    }

    public function create(array $data): Exercise
    {
        $data['coach_id'] = Auth::id();
    
        $exercise = Exercise::create($data);
        return $exercise->fresh();
    }

    public function update(Exercise $exercise, array $data): Exercise
    {
        $exercise->update($data);
        return $exercise->fresh();
    }

    public function delete(Exercise $exercise): void
    {
        $exercise->delete();
    }

    public function find(int $id): ?Exercise
    {
        return Exercise::findOrFail($id);
    }
} 