<?php

namespace App\Http\Controllers\Api\Coach;

use App\Http\Controllers\Controller;
use App\Http\Requests\Exercise\StoreExerciseRequest;
use App\Http\Requests\Exercise\UpdateExerciseRequest;
use App\Http\Resources\ExerciseResource;
use App\Models\Exercise;
use App\Services\ExerciseService;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    protected ExerciseService $exerciseService;

    public function __construct(ExerciseService $exerciseService)
    {
        $this->exerciseService = $exerciseService;
    }

    public function index(Request $request)
    {
        $exercises = $this->exerciseService->list($request->all());
        $exercises = ExerciseResource::collection($exercises);
        return $this->paginateSuccessResponse(__('messages.done'), $exercises);
    }

    public function store(StoreExerciseRequest $request)
    {
        $data = $request->validated();
        
        // Handle file upload
        if ($request->hasFile('link_file')) {
            $file = $request->file('link_file');
            $path = $file->store('exercises/links', 'public');
            $data['link'] = $path;
        }
        unset($data['link_file']);
        
        $exercise = $this->exerciseService->create($data);
        return $this->dataSuccessResponse(
            __('messages.created'),
            new ExerciseResource($exercise)
        );
    }

    public function show(Exercise $exercise)
    {
        $exercise = $this->exerciseService->find($exercise->id);
        return $this->dataSuccessResponse(
            __('messages.done'),
            new ExerciseResource($exercise)
        );
    }

    public function update(UpdateExerciseRequest $request, Exercise $exercise)
    {
        $data = $request->validated();
        
        $exercise = $this->exerciseService->update($exercise, $data);
        return $this->dataSuccessResponse(
            __('messages.updated'),
            new ExerciseResource($exercise)
        );
    }

    public function destroy(Exercise $exercise)
    {
        $exercise = $this->exerciseService->find($exercise->id);
        if ($exercise->coach_id !== auth()->id()) {
            return $this->errorResponse(__('messages.unauthorized'), 403);
        }
        $this->exerciseService->delete($exercise);
        return $this->successResponse(__('messages.deleted'));
    }

} 