<?php

namespace App\Services;

use App\Models\Advertisement;
use App\Models\AdvertisementTranslation;

class AdvertisementService
{
    public function showAll($num)
    {
        $advertisements = Advertisement::paginate($num);
        return $advertisements;
    }

    public function create($data)
    {
        $arr = [
            'en' => [
                'title' => $data['title_en'],
                'description' => $data['description_en'],
            ],
            'ar' => [
            'title' => $data['title_ar'],
            'description' => $data['description_ar'],
            ],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date']

        ];
        $advertisement = Advertisement::create($arr);
        if (isset($data['image']))
        {
            $extension = request()->file('image')->getClientOriginalExtension();
            $randomFileName = str()->random(10) . '.' . $extension;
            $advertisement->addMediaFromRequest('image')->usingFileName($randomFileName)->toMediaCollection('advertisement');
        }
        return $advertisement;
    }

    public function show($id)
    {
        $advertisement = Advertisement::findOrFail($id);
        return $advertisement;
    }

    public function update($id, $data)
    {
        Advertisement::whereId($id)->update([
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date']
        ]);
        foreach (['en','ar'] as $lang)
        {
            AdvertisementTranslation::where('locale',$lang)->whereItemId($data['id'])->update([
                'title' => $data['title_'.$lang],
                'description' => $data['description_'.$lang],
            ]);
        }
        $advertisement = $this->show($id);
        if (isset($data['image']))
        {
            $advertisement->clearMediaCollection('item');
            $extension = request()->file('image')->getClientOriginalExtension();
            $randomFileName = str()->random(10) . '.' . $extension;
            $advertisement->addMediaFromRequest('image')->usingFileName($randomFileName)->toMediaCollection('advertisement');
        }
        return $advertisement;
    }

    public function destroy($id)
    {
        return Advertisement::whereId($id)->delete();
    }
}
