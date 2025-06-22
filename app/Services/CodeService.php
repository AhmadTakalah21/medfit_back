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
        return Cache::remember('admin.codes_' . md5(json_encode($filters) . $request->per_page), now()->addMinutes(10), function () use ($request) {
            return QueryBuilder::for(Code::class)->with([
                'department.currentTranslation'
            ])
                ->allowedFilters([
                    AllowedFilter::exact('departemtn_id'),
                    AllowedFilter::scope('search')
                ])->latest()->paginate($request->per_page);
        });
    }

    public function create($data)
    {
        $code = Code::create($data);
        return $code;
    }


    public function show(string $id)
    {
        $code = Code::findOrFail($id);
        return $code;
    }

    public function update($id, $data)
    {
        Code::whereId($data['id'])->update($data);
        $code = $this->show($id);
        return $code;
    }

    public function destroy(string $id)
    {
        return Code::whereId($id)->delete();
    }
}
