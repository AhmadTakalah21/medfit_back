<?php

namespace App\Services;

use App\Models\levelTranslation;
use App\Models\Level;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedFilter;

class LevelService
{
    public function all($filters, $request)
    {

        return QueryBuilder::for(Level::class)
            ->allowedFilters([
                AllowedFilter::exact('type'), // This allows filtering by "type"
            ])
            ->paginate($request->per_page ?? 20);
    }

    public function create($data)
    {
        if (isset($data['image'])) {
            $path = $data['image']->store('levels', 'public');
            $data['image'] = $path;
        }
        $data['time'] = now();
        return Level::create($data);
    }

    public function show(string $id)
    {
        $level = Level::findOrFail($id);
        return $level;
    }

    public function update($id, $data)
    {
        $level = Level::findOrFail($id);

        if (isset($data['name'])) {
            $level->name = $data['name'];
        }

        if (isset($data['description'])) {
            $level->description = $data['description'];
        }

        if (isset($data['time'])) {
            $level->time = $data['time'];
        }

        if (isset($data['type'])) {
            $level->type = $data['type'];
        }

        if (isset($data['image'])) {
            if ($level->image != null)
                deleteFromPublic($level->image);
            $level->image = uploadToPublic($data['image'], 'levels');
        }
        $level->save();

        $level = $this->show($id);
        return $level;
    }

    public function destroy(string $id)
    {
        return Level::whereId($id)->delete();
    }
}
