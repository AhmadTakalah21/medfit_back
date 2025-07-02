<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Code\StoreCodeRequest;
use App\Http\Requests\Code\UpdateCodeRequest;
use App\Http\Resources\CodeResource;
use App\Services\CodeService;
use Illuminate\Http\Request;

class CodeController extends Controller
{
    public function __construct(private CodeService $codeService) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $items = $this->codeService->all($request->filter, $request);
        $data = CodeResource::collection($items);
        return $this->paginateSuccessResponse(__('messages.done'), $data, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCodeRequest $request)
    {
        $data = $request->validated();
        $item = $this->codeService->create($data);
        $data = CodeResource::make($item);
        return $this->dataSuccessResponse(__('messages.created'), $data);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = $this->codeService->show($id);
        $data = CodeResource::make($user);
        return $this->dataSuccessResponse(__('messages.done'), $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCodeRequest $request, string $id)
    {
        $data = $request->validated();
        $user = $this->codeService->update($id, $data);
        $data = CodeResource::make($user);
        return $this->dataSuccessResponse(__('messages.updated'), $data);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $delete = $this->codeService->destroy($id);
        if ($delete == 0)
            return $this->errorResponse(__('messages.error'), '', 500);
        return $this->successResponse(__('messages.deleted'), '', 200);
    }
}
