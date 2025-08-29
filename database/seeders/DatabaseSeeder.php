<?php

namespace Database\Seeders;

use App\Models\Code;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // $this->call(
        //     [
        //         RoleSeeder::class,
        //         DepartmentSeeder::class,
        //         CodeSeeder::class,
        //         SubscriptionSeeder::class,
        //         SettingSeeder::class
        //     ]
        // );

        // $admin = User::create([
        //     'name' => 'admin',
        //     'email' => 'admin@gmail.com',
        //     'password' => 'password',
        //     'phone' => '0999999999',
        //     'is_active' => 1,
        // ]);

        // $dietitian = User::create([
        //     'name' => 'dietitian',
        //     'email' => 'dietitian@gmail.com',
        //     'password' => 'password',
        //     'phone' => '0999999997',
        //     'is_active' => 1,
        // ]);

        // $coach = User::create([
        //     'name' => 'coach',
        //     'email' => 'coach@gmail.com',
        //     'password' => 'password',
        //     'phone' => '0999999996',
        //     'is_active' => 1,
        // ]);

        // $user = User::create([
        //     'name' => 'user',
        //     'email' => 'user@gmail.com',
        //     'password' => 'password',
        //     'phone' => '0999999998',
        //     'is_active' => 1,
        // ]);

        $psychologist = User::create([
            'name' => 'psychologist',
            'email' => 'psychologist@gmail.com',
            'password' => 'password',
            'phone' => '0999999994',
            'is_active' => 1,
        ]);

        // $admin->assignRole(['admin']);
        // $dietitian->assignRole(['dietitian']);
        // $coach->assignRole(['coach']);
        // $user->assignRole(['user']);
        $psychologist->assignRole(['psychologist']);
    }
}
