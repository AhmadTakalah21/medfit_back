<?php

namespace App\Http\Controllers\Api\Dietitian;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ingredient\StoreIngredientRequest;
use App\Http\Requests\Ingredient\UpdateIngredientRequest;
use App\Http\Resources\IngredientResource;
use App\Services\IngredientService;
use Illuminate\Http\Request;

class IngredientController extends Controller
{
    protected IngredientService $ingredientService;

    public function __construct(IngredientService $ingredientService)
    {
        $this->ingredientService = $ingredientService;
    }

    public function index(Request $request)
    {
        $ingredients = $this->ingredientService->list($request->filter ?? []);
        $ingredient = IngredientResource::collection($ingredients);
        return $this->paginateSuccessResponse(__('messages.done'), $ingredient);
    }

    public function store(StoreIngredientRequest $request)
    {
        $ingredient = $this->ingredientService->create($request->validated());
        return $this->dataSuccessResponse(
            __('messages.created'),
            new IngredientResource($ingredient)
        );
    }

    public function show($id)
    {
        $ingredient = $this->ingredientService->find($id);
        return $this->dataSuccessResponse(
            __('messages.done'),
            new IngredientResource($ingredient)
        );
    }

    public function update(UpdateIngredientRequest $request, $id)
    {
        $ingredient = $this->ingredientService->find($id);
        
        $ingredient = $this->ingredientService->update($ingredient, $request->validated());
        
        return $this->dataSuccessResponse(
            __('messages.updated'),
            new IngredientResource($ingredient)
        );
    }

    public function destroy($id)
    {
        $ingredient = $this->ingredientService->find($id);
        
        $this->ingredientService->delete($ingredient);
        
        return $this->successResponse(__('messages.deleted'));
    }
}
