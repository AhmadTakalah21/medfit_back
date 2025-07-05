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
                    AllowedFilter::exact('department_id'),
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
        return Code::with('department')->findOrFail($id);
    }

    public function update(Code $code , array $data)
    {
        $code->update($data);
        
        return $this->show($code->id); 
    }

    public function destroy(Code  $code)
    {
        return $code->delete();
    }
}
