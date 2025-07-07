<?php

namespace App\Services;

use App\Enums\CodeUserStatusEnum;
use App\Models\Code;
use App\Models\User;
use App\Notifications\NewUserRegisteredNotification;
use Illuminate\Support\Facades\Cache;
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
        $cacheKey = 'admin.users_' . md5(json_encode($filters) . $request->per_page);
        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($filters, $request) {
            return QueryBuilder::for(User::class)
                ->allowedFilters([
                    AllowedFilter::scope('role'),
                    AllowedFilter::exact('status'),
                    AllowedFilter::scope('search'),
                ])
                ->with('information')
                ->paginate($request->per_page);
        });
    }
    public function create($data)
    {
        $user = User::create($data);
        $user->assignRole($data['role']);
        return $user;
    }

    public function show(string $id)
    {
        $user = User::findOrFail($id);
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
    public function updateUser($user, $data)
    {
        $user->name = $data['name'] ?? $user->name;
        $user->email = $data['email'] ?? $user->email;
        $user->phone = $data['phone'] ?? $user->phone;
        $user->gender = $data['gender'] ?? $user->gender;
        $user->birthday = $data['birthday'] ?? $user->birthday;
        $user->is_active = $data['is_active'] ?? $user->is_active;
        $user->level_id = $data['level_id'] ?? $user->level_id;
        $user->status = $data['status'] ?? $user->status;
        $user->save();
        return $user->load('currentLevel');
    }
    public function destroy(string $id)
    {
        return User::whereId($id)->delete();
    }

    public function sendNotificaionToAdmins(User $newUser){

        $admins=$this->getAdmins();

        $admins->each->notify(new NewUserRegisteredNotification($newUser));
    }


    public function getAdmins(){
        return User::where('role','admin')->get();
    }

}
