<?php

namespace App\Services;

use App\Models\levelTranslation;
use App\Models\Level;

class LevelService
{
    public function all($num)
    {
        $levels = Level::latest()->paginate($num);
        return $levels;
    }

    public function create($data)
    {
        $level = Level::create($data);
        return $level;
    }

    public function show(string $id)
    {
        $level = Level::findOrFail($id);
        return $level;
    }

    public function update($id, $data)
    {
        Level::whereId($data['id'])->update($data);
        $level = $this->show($id);
        return $level;
    }

    public function destroy(string $id)
    {
        return Level::whereId($id)->delete();
    }
}
