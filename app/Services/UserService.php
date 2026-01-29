<?php

namespace App\Services;

use App\Enums\CodeUserStatusEnum;
use App\Models\Code;
use App\Models\Level;
use App\Models\User;
use App\Notifications\NewUserRegisteredNotification;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class UserService
{
    public function all($num)
    {
        $users = User::withoutRole('admin')->latest()->paginate($num);
        return $users;
    }

    public function getUsers($filters, $request)
    {
        // dd(User::query()->find(59));
        $cacheKey = 'admin.users_' . md5(json_encode($filters) . $request->per_page);

        //        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($filters, $request) {
        $query = QueryBuilder::for(User::class)
            ->allowedFilters([
                AllowedFilter::scope('role'),
                AllowedFilter::exact('status'),
                AllowedFilter::scope('search'),
                AllowedFilter::scope('employee_id'),
            ])
            ->with([
                'information',
                'subscription',
                'codes',
                'consultation'
                // 'coachSubscriptions',
                // 'doctorSubscriptions',
                // 'dietitianSubscr iptions'
            ])->withCount(['coachSubscriptions', 'doctorSubscriptions', 'dietitianSubscriptions'])
            ->latest();

        Log::info($query->get());
        // If no 'role' filter is set, exclude admins
        if (empty($filters['role'])) {
            $query->whereDoesntHave('roles', function ($q) {
                $q->whereIn('name', ['admin', 'user']);
            });
        }

        return $query->paginate($request->per_page);
    }

    public function create($data)
    {
        $user = User::create($data);
        $user->assignRole($data['role']);
        return $user;
    }

    public function show(string $id)
    {
        $user = User::with(['mealPlans.mealPlanDays.meals', 'information'])->findOrFail($id);
        return $user;
    }

    public function showByEmail($email)
    {
        $user = User::where('email', $email)->first();
        return $user;
    }

    public function update($id, $data)
    {
        $user = User::whereId($id)->update($data);
        return $user;
    }

    public function updateUser(User $user, $data)
    {
        $levelChanged = isset($data['level_id']) && $user->level_id != $data['level_id'];

        $user->update([
            'name' => $data['name'] ?? $user->name,
            'email' => $data['email'] ?? $user->email,
            'phone' => $data['phone'] ?? $user->phone,
            'gender' => $data['gender'] ?? $user->gender,
            'birthday' => $data['birthday'] ?? $user->birthday,
            'is_active' => $data['is_active'] ?? $user->is_active,
            'level_id' => $data['level_id'] ?? $user->level_id,
            'status' => $data['status'] ?? $user->status,
        ]);
        if (!empty($data['role'])) {
            $user->roles()->sync(Role::query()->where('name', $data['role'])->pluck('id')->toArray());
        }

        //        return $user->load('currentLevel');

        if ($levelChanged) {
            $this->notifyUserAboutLevelChange($user);
        }


        return $user;
    }

    public function destroy(string $id)
    {
        return User::whereId($id)->delete();
    }

    public function sendNotificaionToAdmins(User $newUser)
    {

        $admins = $this->getAdmins();

        $notificationData = [
            'title' => 'New Subscription',
            'message' => 'A new user has registered: ' . $newUser->name,
            'imageUrl' => null,
            'data' => [],
        ];

        app(NotificationService::class)->dispatchNotifications(
            $admins,
            $notificationData
        );
    }


    protected function notifyUserAboutLevelChange(User $user)
    {
        $newLevel = Level::find($user->level_id);

        $notificationData = [
            'title' => 'Membership Level Updated',
            'message' => $newLevel
                ? "Your membership level has been changed to {$newLevel->name}"
                : 'Your membership level has been updated',
            'imageUrl' => null,
            'data' => [
                'type' => 'level_changed',
                'new_level_id' => $user->level_id,
            ],
        ];

        app(NotificationService::class)->dispatchNotifications(
            [$user],
            $notificationData
        );
    }

    public function getAdmins()
    {
        return User::role('admin')->get();
    }

    public function getSubscribersForUser(string $userId, $request)
    {
        $subscribers = User::whereHas('subscriptions', function ($query) use ($userId) {
            $query->where('coach_id', $userId)
                ->orWhere('dietitian_id', $userId);
        })->paginate(page: $request->page ?? 1, perPage: $request->per_page ?? 10);
        return $subscribers;
    }

    public function updateMyProfile(array $data)
    {
        $user = user();
        if (array_key_exists('image', $data) && is_file($data['image'])) {
            if ($user->image != null) {
                $path = update_image($user->image, $data['image'], 'users');
            } else {
                $path = upload_image($data['image'], 'users');
            }
            $data['image'] = 'storage/' . $path;
        }
        $user->update($data);
        return $user;
    }
}
