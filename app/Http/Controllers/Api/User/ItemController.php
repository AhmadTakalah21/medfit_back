<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\ItemResource;
use App\Models\Point;
use App\Models\UserItem;
use App\Services\ItemService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => ['required', 'exists:items,id']
        ]);
        return DB::transaction(function () use ($request) {
            $user = user();

            $item = $this->itemService->show($request->item_id);

            //if ($item->level->name <= $user->level->name) {
            if (UserItem::where('user_id', $user->id)->where('item_id', $item->id)->exists()) {
                return $this->errorResponse(__('messages.item_already_owned'), '', 400);
            }
            if ($user->total_points >= $item->price) {
                Point::create([
                    'subscriber_id' => $user->id,
                    'points' => $item->price * -1,
                ]);
                UserItem::create([
                    'item_id' => $request->item_id,
                    'user_id' => $user->id,
                ]);

                return $this->dataSuccessResponse(
                    __('messages.done'),
                    new ItemResource($item),
                );
            } else {
                return $this->errorResponse(__('messages.not_have_enough_points'));
            }
            // } else {

            //     return $this->errorResponse(__('messages.not_achieve_the_required'));
            // }
        });
    }
}
