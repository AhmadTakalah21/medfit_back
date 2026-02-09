<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Setting::firstOrCreate(['name' => 'Medfit'], [
            'name' => 'Medfit',
            'app_url_android' => 'https://test',
            'app_url_ios' => 'https://test',
            'email' => 'test@gmail.com',
            'support_phone_number' => '0912345678',
//            'psychological_support_number' => '0912345678'
            'emergencies_phone' => '0912345678',
        ]);
    }
}
