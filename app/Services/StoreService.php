<?php

namespace App\Services;

use App\Models\Item;
use App\Models\ItemTranslation;

class StoreService
{
    public function showAllItem($num)
    {
        $items = Item::paginate($num);
        return $items;
    }

    public function create($data)
    {
        $item = Item::create(['price' => $data['price']]);
        $item->translateOrNew('en')->name = $data['name_en'];
        $item->translateOrNew('en')->description = $data['description_en'];
        $item->translateOrNew('ar')->name = $data['name_ar'];
        $item->translateOrNew('ar')->description = $data['description_ar'];
        $item->save();

        if (isset($data['image']))
        {
            $extension = request()->file('image')->getClientOriginalExtension();
            $randomFileName = str()->random(10) . '.' . $extension;
            $item->addMediaFromRequest('image')->usingFileName($randomFileName)->toMediaCollection('item');
        }
        return $item;
    }

    public function show($id)
    {
        $item = Item::findOrFail($id);
        return $item;
    }

    public function update($id, $data)
    {
        Item::whereId($id)->update([
            'price' => $data['price']
        ]);
        foreach (['en','ar'] as $lang)
        {
            ItemTranslation::where('locale',$lang)->whereItemId($id)->update([
                'name' => $data['name_'.$lang],
                'description' => $data['description_'.$lang],
            ]);
        }
        $item = $this->show($id);
        if (isset($data['image']))
        {
            $item->clearMediaCollection('item');
            $extension = request()->file('image')->getClientOriginalExtension();
            $randomFileName = str()->random(10) . '.' . $extension;
            $item->addMediaFromRequest('image')->usingFileName($randomFileName)->toMediaCollection('item');
        }
        return $item;
    }

    public function destroy($id)
    {
        return Item::whereId($id)->delete();
    }
}
