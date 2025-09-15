<?php

namespace App\Services;

use App\Models\Item;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedFilter;

class ItemService
{
    public function getItems($filters, $request)
    {
        $page = $request->get('page', 1);
        $cacheKey = 'items_' . md5(json_encode($filters) . $request->per_page . $page);

        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($filters, $request) {
            return QueryBuilder::for(Item::class)
                ->with(['currentTranslation', 'level'])
                ->allowedFilters([
                    AllowedFilter::scope('search'),
                    AllowedFilter::scope('type'),
                    AllowedFilter::exact('level_id'),
                ])
                ->paginate($request->per_page);
        });
    }


    public function create($data)
    {
        return DB::transaction(function () use ($data) {
            $item = new Item();
            $item->price = $data['price'];
            $item->link = $data['link'] ?? null;
            $item->level_id = $data['level_id'];
            if (isset($data['image'])) {
                $item->image_path = uploadToPublic($data['image'], 'items');
            }
            $item->save();
            $item->syncTranslations($data, ['name', 'description']);
            forgetCacheByPrefix('items_');
            return $item;
        });
    }

    public function show($id)
    {
        return Item::with(['currentTranslation', 'level'])->findOrFail($id);
    }

    public function update($item, $data)
    {
        return DB::transaction(function () use ($item, $data) {
            $item = Item::query()->findOrFail($item);
            if (isset($data['price'])) {
                $item->price = $data['price'];
            }
            if (isset($data['link'])) {
                $item->link = $data['link'];
            }
            if (isset($data['level_id'])) {
                $item->level_id = $data['level_id'];
            }
            if (isset($data['image'])) {
                deleteFromPublic($item->image_path);
                $item->image_path = uploadToPublic($data['image'], 'items');
            }

            $item->save();

            if (isset($data['name'])) {
                foreach ($data['name'] as $locale => $name) {
                    $item->translations()->updateOrCreate(
                        ['locale' => $locale],
                        [
                            'name' => $name,
                        ]
                    );
                }
            }

            if (isset($data['description'])) {
                foreach ($data['description'] as $locale => $description) {
                    $item->translations()->updateOrCreate(
                        ['locale' => $locale],
                        [
                            'description' => $description,
                        ]
                    );
                }
            }

            forgetCacheByPrefix('items_');
            return $item;
        });
    }

    public function destroy(Item $item)
    {
        $item->delete();
        forgetCacheByPrefix('items_');
        return true;
    }
}
