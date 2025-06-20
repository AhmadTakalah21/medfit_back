<?php

namespace App\Services;

use App\Models\Department;
use App\Models\DepartmentTranslation;

class DepartmentService
{
    public function all($num)
    {
        $department = Department::latest()->paginate($num);
        return $department;
    }

    public function create($data)
    {
        $arr = [
            'en' => [
                'name' => $data['name_en'],
            ],
            'ar' => [
            'name' => $data['name_ar'],
            ],
        ];
        $department = Department::create($arr);
        return $department;
    }


    public function show(string $id)
    {
        $department = Department::findOrFail($id);
        return $department;
    }

    public function update($id, $data)
    {
        foreach (['en','ar'] as $lang)
        {
            DepartmentTranslation::where('locale',$lang)->whereItemId($data['id'])->update([
                'name' => $data['name_'.$lang],
            ]);
        }
        $department = $this->show($id);
        return $department;
    }


    public function destroy(string $id)
    {
        return Department::whereId($id)->delete();
    }
}
