<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Item\StoreItemRequest;
use App\Http\Requests\Item\UpdateItemRequest;
use App\Http\Resources\ItemResource;
use App\Services\StoreService;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function __construct(private StoreService $storeService) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = $this->storeService->showAllItem(request()->input('per_page', 20));
        $data = ItemResource::collection($items);
        return $this->paginateSuccessResponse($data, 'found Successfully', 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreItemRequest $request)
    {
        $data = $request->validated();
        $item = $this->storeService->create($data);
        $data = ItemResource::make($item);
        return $this->dataSuccessResponse(__('messages.done'), $data);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = $this->storeService->show($id);
        $data = ItemResource::make($user);
        return $this->dataSuccessResponse(__('messages.done'), $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateItemRequest $request, string $id)
    {
        $data = $request->validated();
        $user = $this->storeService->update($id, $data);
        $data = ItemResource::make($user);
        return $this->dataSuccessResponse(__('messages.updated'), $data);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $delete = $this->storeService->destroy($id);
        if ($delete == 0)
            return $this->errorResponse(__('messages.error'), '', 500);
        return $this->successResponse(__('messages.deleted'), '', 200);
    }
}
