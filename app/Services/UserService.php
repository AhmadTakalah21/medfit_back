<?php

namespace App\Services;

use App\Models\User;

class UserService
{
    public function all($num)
    {
        $users = User::withoutRole('admin')->latest()->paginate($num);
        return $users;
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

    public function destroy(string $id)
    {
        return User::whereId($id)->delete();
    }
}
