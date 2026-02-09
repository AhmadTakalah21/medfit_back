<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
//        Role::create(['name' => 'admin']);
//        Role::create(['name' => 'user']);
//        Role::create(['name' => 'doctor']);
//        Role::create(['name' => 'coach']);
//        Role::create(['name' => 'dietitian']);
//        Role::create(['name' => 'psychologist']);

        $admin = User::query()->create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => 'password',
            'phone' => '0999999999',
            'gender' => 'male',
            'birthday' => now(),
        ]);
        $admin->assignRole('admin');
    }
}
