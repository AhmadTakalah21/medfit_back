<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Item\StoreItemRequest;
use App\Http\Requests\Item\UpdateItemRequest;
use App\Http\Resources\ItemResource;
use App\Models\Item;
use App\Services\ItemService;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function __construct(private ItemService $itemService) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $items = $this->itemService->getItems($request->filter, $request);
        $data = ItemResource::collection($items);
        return $this->paginateSuccessResponse(__('messages.done'), $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreItemRequest $request)
    {
        // return $request;
        return $this->dataSuccessResponse(
            __('messages.created'),
            new ItemResource($this->itemService->create($request->validated()))
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        return $this->dataSuccessResponse(
            __('messages.done'),
            new ItemResource($item->load(['currentTranslation', 'level']))
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateItemRequest $request, Item $item)
    {
        return $this->dataSuccessResponse(
            __('messages.updated'),
            new ItemResource($this->itemService->update($item, $request->validated()))
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        $delete = $this->itemService->destroy($item);
        if ($delete == 0)
            return $this->errorResponse(__('messages.general_error'), '', 500);
        return $this->successResponse(__('messages.deleted'));
    }
}
