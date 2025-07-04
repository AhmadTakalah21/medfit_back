<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\ItemResource;
use App\Services\ItemService;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function __construct(private ItemService $itemService) {}
    public function index(Request $request)
    {
        $user = user();
        $request->merge(['filter.level_id' => $user->level_id]);
        $items = $this->itemService->getItems($request->filter, $request);
        return $this->paginateSuccessResponse(
            __('messages.done'),
            ItemResource::collection($items)
        );
    }
}
