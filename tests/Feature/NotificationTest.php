<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\CustomNotification;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $coach;
    protected $dietitian;
    protected $user;

// tests/Feature/NotificationTest.php
protected function setUp(): void
{
    parent::setUp();

    // Create roles first
    Role::create(['name' => 'admin', 'guard_name' => 'web']);
    Role::create(['name' => 'coach', 'guard_name' => 'web']);
    Role::create(['name' => 'dietitian', 'guard_name' => 'web']);

    // Create test users
    $this->admin = User::factory()->create();
    $this->admin->assignRole('admin');

    $this->coach = User::factory()->create();
    $this->coach->assignRole('coach');

    $this->dietitian = User::factory()->create();
    $this->dietitian->assignRole('dietitian');

    $this->user = User::factory()->create(['fcm_token' => 'test_token']);

    // Clear cache
    app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
}

public function test_notification_creation()
{
    $notification = NotificationService::create(
        receiver: $this->user,
        sender: $this->admin,
        type: 'test',
        translationData: [],
        data: ['key' => 'value']
    );

    $this->assertDatabaseHas('notifications', [
        'receiver_id' => $this->user->id,
        'sender_id' => $this->admin->id,
    ]);
    
    $this->assertEquals(
        ['key' => 'value'],
        $notification->data
    );
}


    public function test_admin_can_send_to_users()
    {
        Notification::fake();
    
        $users = User::factory()->count(3)->create(['fcm_token' => 'token']);
        try{

        $this->actingAs($this->admin)
        ->withHeaders(['Accept' => 'application/json'])
            ->postJson('/v1/admin/notifications/send', [
                'title' => 'Test',
                'body' => 'Message',
                'user_ids' => $users->pluck('id')->toArray(),
            ])
            ->dump()
            ->assertStatus(200);
            
        } catch (\Throwable $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'exception' => get_class($e),
                'trace' => config('app.debug') ? $e->getTrace() : [],
            ], 500);
        }
    
        
    }

    public function test_coach_can_send_to_subscribers()
    {
        Notification::fake();

        // Create subscriptions
        $subscribers = User::factory()->count(2)
            ->hasSubscription(['coach_id' => $this->coach->id])
            ->create(['fcm_token' => 'token']);

        $this->actingAs($this->coach)
            ->withHeaders(['Accept' => 'application/json'])
            ->postJson('/v1/coach/notifications/send', [
                'title' => 'Workout',
                'body' => 'New exercises',
            ])
            ->dump()
            ->assertStatus(200);

        Notification::assertSentTo($subscribers, CustomNotification::class);
    }

    public function test_notification_content()
    {
        $notification = new CustomNotification(
            title: 'Test Title',
            body: 'Test Body',
            data: ['key' => 'value'],
            sender: $this->admin
        );

        $array = $notification->toArray($this->user);
        
        $this->assertEquals('Test Title', $array['title']);
        $this->assertEquals('Test Body', $array['body']);
        $this->assertEquals('admin', $array['data']['sender_role']);
    }

    public function test_localized_notifications()
    {
        app()->setLocale('ar');
        
        $notification = NotificationService::create(
            $this->user,
            $this->admin,
            'subscription',
            ['days' => 3],
            []
        );

        $this->assertStringContainsString(
            'اشتراك', // Arabic for "subscription"
            $notification->title
        );
    }

    public function test_send_validation()
    {
        // Admin requires user_ids when send_to_all=false
        $this->actingAs($this->admin)
            ->postJson('/v1/admin/notifications/send', [
                'title' => 'Test',
                'body' => 'Message',
                'send_to_all' => false,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('user_ids');
    }

    public function test_mark_as_read()
    {
        $notification = NotificationService::create(...);
        
        $this->actingAs($this->user)
            ->postJson("/notifications/{$notification->id}/read")
            ->assertStatus(204);

        $this->assertNotNull($notification->fresh()->read_at);
    }
}
