<?php

namespace App\Services;

use App\Models\Code;

class CodeService
{
    public function all($num)
    {
        $codes = Code::latest()->paginate($num);
        return $codes;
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
