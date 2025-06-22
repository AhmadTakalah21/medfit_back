<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Code;
use App\Enums\CodeStatusEnum;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class CodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $total = 1000; // عدد الأكواد الإجمالي
        $perDepartment = $total / 2;

        // IDs للقسمين: dietician = 4, coach = 5
        $departments = [
            1 => 'Dietician',
            2 => 'Coach'
        ];

        foreach ($departments as $departmentId => $label) {
            for ($i = 0; $i < $perDepartment; $i++) {
                Code::create([
                    'code' => strtoupper(Str::random(10) . $departmentId . $i),
                    'department_id' => $departmentId,
                    'start_date' => Carbon::now(),
                    'end_date' => Carbon::now()->addDays(30),
                    'status' => CodeStatusEnum::ACTIVE->value,
                ]);
            }
        }
    }
}
