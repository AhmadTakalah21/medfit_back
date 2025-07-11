<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Level\StoreLevelRequest;
use App\Http\Requests\Level\UpdateLevelRequest;
use App\Http\Resources\LevelResource;
use App\Services\LevelService;
use Illuminate\Http\Request;

class LevelController extends Controller
{
    public function __construct(private LevelService $levelService)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $levels = $this->levelService->all($request->all(), $request);
        $data = LevelResource::collection($levels);
        return $this->paginateSuccessResponse(__('messages.done'), $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLevelRequest $request)
    {
        $data = $request->validated();
        $level = $this->levelService->create($data);
        $data = LevelResource::make($level);
        return $this->dataSuccessResponse(__('messages.done'), $data);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $level = $this->levelService->show($id);
        $data = LevelResource::make($level);
        return $this->dataSuccessResponse(__('messages.done'), $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLevelRequest $request, string $id)
    {
        $data = $request->validated();
        $level = $this->levelService->update($id, $data);
        $data = LevelResource::make($level);
        return $this->dataSuccessResponse(__('messages.updated'), $data);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $delete = $this->levelService->destroy($id);
        if ($delete == 0)
            return $this->errorResponse(__('messages.error'), '', 500);
        return $this->successResponse(__('messages.deleted'), '', 200);
    }
}
