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
    public function index()
    {
        $levels = $this->levelService->all(request()->input('per_page',20));
        $data = LevelResource::collection($levels);
        return $this->successResponse($data,'found Successfully',200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLevelRequest $request)
    {

        $data = $request->validated();
        $level = $this->levelService->create($data);
        $data = LevelResource::make($level);
        return $this->successResponse($data,"Successfully",200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $level = $this->levelService->show($id);
        $data = LevelResource::make($level);
        return $this->successResponse($data,"Found Successfully",200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLevelRequest $request, string $id)
    {
        $data = $request->validated();
        $level = $this->levelService->update($id,$data);
        $data = LevelResource::make($level);
        return $this->successResponse($data,"Updated Successfully",200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $delete = $this->levelService->destroy($id);
        if($delete == 0)
            return $this->messageErrorResponse("An error occurred in the operation",400);
        return $this->messageSuccessResponse("Deleted Successfully",200);

    }
}