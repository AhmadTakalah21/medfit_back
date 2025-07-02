<?php

namespace Tests\Feature;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSubscriptionManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create roles
        $this->artisan('db:seed', ['--class' => 'RoleSeeder']);
    }

    public function test_admin_can_assign_subscriber_to_coach_and_dietitian()
    {
        // Create admin
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        // Create user, coach, and dietitian
        $user = User::factory()->create();
        $user->assignRole('user');

        $coach = User::factory()->create();
        $coach->assignRole('coach');

        $dietitian = User::factory()->create();
        $dietitian->assignRole('dietitian');

        $data = [
            'user_id' => $user->id,
            'coach_id' => $coach->id,
            'dietitian_id' => $dietitian->id,
            'status' => 1,
        ];

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/admin/subscriptions/assign', $data);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'user' => [
                        'id',
                        'name',
                        'email'
                    ],
                    'coach' => [
                        'id',
                        'name',
                        'email'
                    ],
                    'dietitian' => [
                        'id',
                        'name',
                        'email'
                    ],
                    'status'
                ]
            ]);

        // Verify subscription was created
        $this->assertDatabaseHas('subscriptions', [
            'user_id' => $user->id,
            'coach_id' => $coach->id,
            'dietitian_id' => $dietitian->id,
            'status' => 1,
        ]);
    }

    public function test_admin_can_assign_subscriber_to_coach_only()
    {
        // Create admin
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        // Create user and coach
        $user = User::factory()->create();
        $user->assignRole('user');

        $coach = User::factory()->create();
        $coach->assignRole('coach');

        $data = [
            'user_id' => $user->id,
            'coach_id' => $coach->id,
            'status' => 1,
        ];

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/admin/subscriptions/assign', $data);

        $response->assertStatus(200);

        // Verify subscription was created with only coach
        $this->assertDatabaseHas('subscriptions', [
            'user_id' => $user->id,
            'coach_id' => $coach->id,
            'dietitian_id' => null,
            'status' => 1,
        ]);
    }

    public function test_admin_can_assign_subscriber_to_dietitian_only()
    {
        // Create admin
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        // Create user and dietitian
        $user = User::factory()->create();
        $user->assignRole('user');

        $dietitian = User::factory()->create();
        $dietitian->assignRole('dietitian');

        $data = [
            'user_id' => $user->id,
            'dietitian_id' => $dietitian->id,
            'status' => 1,
        ];

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/admin/subscriptions/assign', $data);

        $response->assertStatus(200);

        // Verify subscription was created with only dietitian
        $this->assertDatabaseHas('subscriptions', [
            'user_id' => $user->id,
            'coach_id' => null,
            'dietitian_id' => $dietitian->id,
            'status' => 1,
        ]);
    }

    public function test_admin_cannot_assign_without_coach_or_dietitian()
    {
        // Create admin
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        // Create user
        $user = User::factory()->create();
        $user->assignRole('user');

        $data = [
            'user_id' => $user->id,
            'status' => 1,
        ];

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/admin/subscriptions/assign', $data);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['assignment']);
    }

    public function test_admin_can_update_existing_subscription()
    {
        // Create admin
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        // Create subscription
        $user = User::factory()->create();
        $user->assignRole('user');

        $coach = User::factory()->create();
        $coach->assignRole('coach');

        $dietitian = User::factory()->create();
        $dietitian->assignRole('dietitian');

        $subscription = Subscription::create([
            'user_id' => $user->id,
            'coach_id' => $coach->id,
            'dietitian_id' => null,
            'status' => 1,
        ]);

        // Update to add dietitian
        $updateData = [
            'user_id' => $user->id,
            'coach_id' => $coach->id,
            'dietitian_id' => $dietitian->id,
            'status' => 1,
        ];

        $response = $this->actingAs($admin, 'sanctum')
            ->putJson("/api/v1/admin/subscriptions/{$subscription->id}", $updateData);

        $response->assertStatus(200);

        // Verify subscription was updated
        $this->assertDatabaseHas('subscriptions', [
            'id' => $subscription->id,
            'user_id' => $user->id,
            'coach_id' => $coach->id,
            'dietitian_id' => $dietitian->id,
        ]);
    }

    public function test_admin_can_get_available_coaches()
    {
        // Create admin
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        // Create coaches
        $coaches = User::factory()->count(3)->create();
        foreach ($coaches as $coach) {
            $coach->assignRole('coach');
        }

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/subscriptions/coaches/list');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'email',
                        'phone'
                    ]
                ]
            ]);
    }

    public function test_admin_can_get_available_dietitians()
    {
        // Create admin
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        // Create dietitians
        $dietitians = User::factory()->count(2)->create();
        foreach ($dietitians as $dietitian) {
            $dietitian->assignRole('dietitian');
        }

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/subscriptions/dietitians/list');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'email',
                        'phone'
                    ]
                ]
            ]);
    }

    public function test_admin_can_get_available_users()
    {
        // Create admin
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        // Create users
        $users = User::factory()->count(5)->create();
        foreach ($users as $user) {
            $user->assignRole('user');
        }

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/subscriptions/users/list');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'email',
                        'phone'
                    ]
                ]
            ]);
    }

    public function test_non_admin_cannot_access_subscription_endpoints()
    {
        // Create regular user
        $user = User::factory()->create();
        $user->assignRole('user');

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/admin/subscriptions');

        $response->assertStatus(403);
    }
} 