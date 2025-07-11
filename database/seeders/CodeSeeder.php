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
        $total = 1000; 


        for ($i = 0; $i < $total; $i++) {
            Code::create([
                'code' => strtoupper(Str::random(10)  . $i),
                'start_date' => Carbon::now(),
                'end_date' => Carbon::now()->addDays(30),
                'status' => CodeStatusEnum::ACTIVE->value,
            ]);
        }
        
    }
}
