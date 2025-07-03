<?php

namespace Database\Seeders;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubscriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get users with different roles
        $users = User::role('user')->take(10)->get();
        $coaches = User::role('coach')->take(3)->get();
        $dietitians = User::role('dietitian')->take(2)->get();

        if ($users->isEmpty() || $coaches->isEmpty() || $dietitians->isEmpty()) {
            $this->command->warn('Please run UserSeeder and RoleSeeder first to create users with proper roles.');
            return;
        }

        foreach ($users as $user) {
            Subscription::create([
                'user_id' => $user->id,
                'coach_id' => $coaches->random()->id,
                'dietitian_id' => $dietitians->random()->id,
                'status' => rand(0, 1), // Random status
            ]);
        }

        $this->command->info('Subscriptions seeded successfully!');
    }
} 