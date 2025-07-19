<?php

namespace App\Services;

use App\Models\Ingredient;
use Illuminate\Support\Facades\Auth;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class IngredientService
{
    public function list(array $filters = [])
    {
        $query = Ingredient::query();

        $query = QueryBuilder::for(Ingredient::class)
                ->allowedFilters([
                    AllowedFilter::scope('search'),
                ])->where('dietitian_id', Auth::id());

        return $query->paginate($filters['per_page'] ?? 15);
    }

    public function create(array $data): Ingredient
    {
        $data = array_merge($data, ['dietitian_id' => Auth::id()]);

        return Ingredient::create($data);
    }

    public function update(Ingredient $ingredient, array $data): Ingredient
    {
        $data = array_merge($data, ['dietitian_id' => Auth::id()]);

        $ingredient->update($data);
        return $ingredient;
    }

    public function delete(Ingredient $ingredient): void
    {
        $ingredient->delete();
    }

    public function find(int $id): ?Ingredient
    {
        return Ingredient::findOrFail($id);
    }
}
