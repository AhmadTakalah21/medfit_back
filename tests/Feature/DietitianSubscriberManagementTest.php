<?php

namespace Tests\Feature;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DietitianSubscriberManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create roles
        $this->artisan('db:seed', ['--class' => 'RoleSeeder']);
    }

    public function test_dietitian_can_view_assigned_subscribers()
    {
        // Create a dietitian
        $dietitian = User::factory()->create();
        $dietitian->assignRole('dietitian');

        // Create some users and subscriptions
        $users = User::factory()->count(3)->create();
        foreach ($users as $user) {
            $user->assignRole('user');
        }

        $coach = User::factory()->create();
        $coach->assignRole('coach');

        // Create subscriptions
        foreach ($users as $user) {
            Subscription::create([
                'user_id' => $user->id,
                'coach_id' => $coach->id,
                'dietitian_id' => $dietitian->id,
                'status' => 1,
            ]);
        }

        $response = $this->actingAs($dietitian, 'sanctum')
            ->getJson('/api/v1/dietitian/subscribers');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'data' => [
                        '*' => [
                            'id',
                            'user' => [
                                'id',
                                'name',
                                'email',
                                'phone',
                                'information'
                            ],
                            'coach',
                            'status',
                            'created_at'
                        ]
                    ]
                ]
            ]);
    }

    public function test_dietitian_can_view_subscriber_details()
    {
        // Create a dietitian
        $dietitian = User::factory()->create();
        $dietitian->assignRole('dietitian');

        // Create a user
        $user = User::factory()->create();
        $user->assignRole('user');

        // Create a coach
        $coach = User::factory()->create();
        $coach->assignRole('coach');

        // Create subscription
        $subscription = Subscription::create([
            'user_id' => $user->id,
            'coach_id' => $coach->id,
            'dietitian_id' => $dietitian->id,
            'status' => 1,
        ]);

        $response = $this->actingAs($dietitian, 'sanctum')
            ->getJson("/api/v1/dietitian/subscribers/{$subscription->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'user' => [
                        'id',
                        'name',
                        'email',
                        'phone'
                    ],
                    'coach',
                    'status'
                ]
            ]);
    }

    public function test_dietitian_can_update_subscriber_information()
    {
        // Create a dietitian
        $dietitian = User::factory()->create();
        $dietitian->assignRole('dietitian');

        // Create a user
        $user = User::factory()->create();
        $user->assignRole('user');

        // Create a coach
        $coach = User::factory()->create();
        $coach->assignRole('coach');

        // Create subscription
        $subscription = Subscription::create([
            'user_id' => $user->id,
            'coach_id' => $coach->id,
            'dietitian_id' => $dietitian->id,
            'status' => 1,
        ]);

        $updateData = [
            'weight' => 75,
            'length' => 170,
            'age' => 30,
            'chronic_diseases' => 'None',
        ];

        $response = $this->actingAs($dietitian, 'sanctum')
            ->putJson("/api/v1/dietitian/subscribers/{$subscription->id}", $updateData);

        $response->assertStatus(200);
        
        // Verify the information was updated
        $this->assertDatabaseHas('information', [
            'user_id' => $user->id,
            'weight' => 75,
            'length' => 170,
            'age' => 30,
        ]);
    }

    public function test_dietitian_cannot_access_other_dietitian_subscribers()
    {
        // Create two dietitians
        $dietitian1 = User::factory()->create();
        $dietitian1->assignRole('dietitian');

        $dietitian2 = User::factory()->create();
        $dietitian2->assignRole('dietitian');

        // Create a user
        $user = User::factory()->create();
        $user->assignRole('user');

        // Create a coach
        $coach = User::factory()->create();
        $coach->assignRole('coach');

        // Create subscription assigned to dietitian1
        $subscription = Subscription::create([
            'user_id' => $user->id,
            'coach_id' => $coach->id,
            'dietitian_id' => $dietitian1->id,
            'status' => 1,
        ]);

        // Try to access with dietitian2
        $response = $this->actingAs($dietitian2, 'sanctum')
            ->getJson("/api/v1/dietitian/subscribers/{$subscription->id}");

        $response->assertStatus(404);
    }
} 