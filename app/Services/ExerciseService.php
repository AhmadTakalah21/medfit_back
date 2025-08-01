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
        
        // Convert numeric values in description to integers
        if (isset($data['description']) && is_array($data['description'])) {
            $data['description'] = $this->convertDescriptionToIntegers($data['description']);
        }
    
        $exercise = Exercise::create($data);
        return $exercise->fresh();
    }

    public function update(Exercise $exercise, array $data): Exercise
    {
        // Convert numeric values in description to integers
        if (isset($data['description']) && is_array($data['description'])) {
            $data['description'] = $this->convertDescriptionToIntegers($data['description']);
        }
        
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

    /**
     * Convert numeric values in description to integers
     */
    private function convertDescriptionToIntegers(array $description): array
    {
        // Convert rounds to integer if it's numeric
        if (isset($description['rounds']) && is_numeric($description['rounds'])) {
            $description['rounds'] = (int) $description['rounds'];
        }
        
        // Convert repeats array values to integers if they're numeric
        if (isset($description['repeats']) && is_array($description['repeats'])) {
            $description['repeats'] = array_map(function($item) {
                return is_numeric($item) ? (int) $item : $item;
            }, $description['repeats']);
        }
        
        return $description;
    }
} 