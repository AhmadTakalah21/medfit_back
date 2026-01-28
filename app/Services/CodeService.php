<?php

namespace App\Services;

use App\Models\Code;
use Illuminate\Support\Facades\Cache;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class CodeService
{
    public function all($filters, $request)
    {
        $cacheKey = 'admin.codes_' . md5(json_encode([
            'filters' => $filters,
            'per_page' => $request->per_page,
            'page' => $request->page,
        ]));

        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($request) {

            return QueryBuilder::for(Code::class)
                ->allowedFilters([
                    AllowedFilter::scope('search')
                ])->latest()->paginate($request->per_page);
        });
    }

    public function create($data)
    {

        $code = Code::create($data);
        forgetCacheByPrefix('admin.codes_');
        return $code;
    }

    public function update(Code $code, array $data)
    {
        $code->update($data);
        forgetCacheByPrefix('admin.codes_');
        return $code->fresh();
    }

    public function destroy($code)
    {
        Code::query()->findOrFail($code)->delete();
        forgetCacheByPrefix('admin.codes_');
        return true;
    }
}
