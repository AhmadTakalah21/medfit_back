<?php

namespace App\Services;

use App\Models\Advertisement;
use App\Models\AdvertisementTranslation;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedFilter;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AdvertisementService
{
    public function getAdvertisements($filters, $request)
    {
        $cacheKey = 'advertisements_' . md5(json_encode($filters) . $request->per_page);
        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($filters, $request) {
            return QueryBuilder::for(Advertisement::class)
                ->with('currentTranslation')
                ->allowedFilters([
                    AllowedFilter::scope('search'),
                    AllowedFilter::scope('active'),
                ])
                ->paginate($request->per_page);
        });
    }

    public function create($data)
    {
        return DB::transaction(function () use ($data) {
            $advertisement = new Advertisement();
            $advertisement->type = $data['type'];
            $advertisement->start_date = $data['start_date'] ?? now();
            $advertisement->end_date = $data['end_date'] ?? now()->addDays(30);
            if (isset($data['image'])) {
                $advertisement->image_path = uploadToPublic($data['image'], 'advertisements');
            }
            $advertisement->save();
            $advertisement->syncTranslations($data, ['title', 'description']);

            forgetCacheByPrefix('advertisements_');
            return $advertisement;
        });
    }

    public function show($id)
    {
        $advertisement = Advertisement::findOrFail($id);
        return $advertisement;
    }

    public function update($advertisement, $data)
    {
        return DB::transaction(function () use ($advertisement, $data) {
            $advertisement = $this->show($advertisement);

            if (isset($data['type'])) {
                $advertisement->type = $data['type'];
            }
            if (isset($data['start_date'])) {
                $advertisement->start_date = $data['start_date'];
            }
            if (isset($data['end_date'])) {
                $advertisement->end_date = $data['end_date'];
            }
            if (isset($data['image'])) {
                deleteFromPublic($advertisement->image_path);
                $advertisement->image_path = uploadToPublic($data['image'], 'advertisements');
            }

            $advertisement->save();
            $advertisement->syncTranslations($data, ['title', 'description'], true);
            forgetCacheByPrefix('advertisements_');
            return $advertisement;
        });
    }

    public function destroy(Advertisement $advertisement)
    {
        $advertisement->delete();
        forgetCacheByPrefix('advertisements_');
        return true;
    }
}
