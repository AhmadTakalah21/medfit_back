<?php

namespace App\Services;

use App\Models\Information;
use Illuminate\Support\Facades\DB;

class InformationService
{
    public function getByUserId(int $userId)
    {
        return Information::where('user_id', $userId)->get();
    }

    public function create(array $data): Information
    {
        return DB::transaction(function () use ($data) {
            return Information::create($data);
        });
    }

    public function update(int $id, array $data): Information
    {
        return DB::transaction(function () use ($id, $data) {
            $information = Information::findOrFail($id);
            $information->update($data);
            return $information;
        });
    }

    public function updateOrCreateByUser(int $userId, array $data): Information
    {
        return DB::transaction(function () use ($userId, $data) {
            return Information::updateOrCreate(
                ['user_id' => $userId],
                $data
            );
        });
    }

    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $information = Information::findOrFail($id);
            return $information->delete();
        });
    }
}
