<?php

namespace App\Http\Controllers\Api\Dietitian;

use App\Http\Controllers\Controller;
use App\Http\Requests\Meal\StoreMealRequest;
use App\Http\Requests\Meal\UpdateMealRequest;
use App\Http\Resources\MealResource;
use App\Models\Meal;
use App\Services\MealService;
use Illuminate\Http\Request;

class MealController extends Controller
{
    protected MealService $mealService;

    public function __construct(MealService $mealService)
    {
        $this->mealService = $mealService;
    }

    public function index(Request $request)
    {
        $meals = $this->mealService->list($request->all());
        $meals = MealResource::collection($meals);
        return $this->paginateSuccessResponse(__('messages.done'), $meals);
    }

    public function store(StoreMealRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('link_file')) {
            $file = $request->file('link_file');
            $path = $file->store('meals/links', 'public');
            $data['link'] = $path;
        }
        unset($data['link_file']);
        $meal = $this->mealService->create($data);
        return $this->dataSuccessResponse(
            __('messages.created'),
            new MealResource($meal)
        );
    }

    public function show(Meal $meal)
    {
        $meal = $this->mealService->find($meal->id);
        return $this->dataSuccessResponse(
            __('messages.done'),
            new MealResource($meal)
        );
    }

    public function update(UpdateMealRequest $request, Meal $meal)
    {
        $meal = $this->mealService->update($meal, $request->validated());
        return $this->dataSuccessResponse(
            __('messages.updated'),
            new MealResource($meal)
        );
    }

    public function destroy($meal)
    {
        $meal = $this->mealService->find($meal);
        $this->mealService->delete($meal);
        return $this->successResponse(__('messages.deleted'));
    }
}
