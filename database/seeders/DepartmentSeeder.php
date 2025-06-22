<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            [
                'translations' => [
                    'name' => [
                        'en' => 'Dietician',
                        'ar' => 'أخصائي تغذية',
                    ]
                ]
            ],
            [
                'translations' => [
                    'name' => [
                        'en' => 'Coach',
                        'ar' => 'مدرب رياضي',
                    ]
                ]
            ],
        ];

        foreach ($departments as $data) {
            $department = Department::create(['is_active' => true]);
            $department->syncTranslations($data['translations'], ['name']);
        }
    }
}
