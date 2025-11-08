<?php

namespace App\Services;

use App\Models\Meal;
use App\Models\MealIngredient;
use Illuminate\Support\Facades\Auth;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class MealService
{
    public function list(array $filters = [])
    {
        $query = QueryBuilder::for(Meal::class)
            ->with(['mealIngredients.ingredient'])
            ->allowedFilters([
                AllowedFilter::scope('search'),
                AllowedFilter::exact('type'),
            ])
            ->where('dietitian_id', Auth::id());

        return $query->paginate($filters['per_page'] ?? 15);
    }

    public function create(array $data): Meal
    {
        $ingredients = $data['ingredients'] ?? [];
        unset($data['ingredients']);
        $data['dietitian_id'] = Auth::id();
        $meal = Meal::create($data);
        $this->syncIngredients($meal, $ingredients);
        return $meal->fresh(['mealIngredients.ingredient']);
    }

    public function update($meal, array $data): Meal
    {
        $meal = Meal::query()->findOrFail($meal);

        if (isset($data['ingredients'])) {
            $ingredients = $data['ingredients'] ?? null;
            unset($data['ingredients']);
            $this->syncIngredients($meal, $ingredients);
        }

        $meal->update($data);
        return $meal->fresh(['mealIngredients.ingredient']);
    }

    public function delete(Meal $meal): void
    {
        $meal->delete();
    }

    public function find(int $id): ?Meal
    {
        return Meal::with(['mealIngredients.ingredient'])->findOrFail($id);
    }

    protected function syncIngredients(Meal $meal, array $ingredients)
    {
        $meal->mealIngredients()->delete();
        foreach ($ingredients as $ingredient) {
            $meal->mealIngredients()->create([
                'ingredient_id' => $ingredient['ingredient_id'],
                'quantity' => $ingredient['quantity'],
            ]);
        }
    }
}
