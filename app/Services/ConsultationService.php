<?php

namespace App\Services;

use App\Models\Consultation;
use Illuminate\Support\Facades\Auth;

class ConsultationService
{

    public function all()
    {
        $user = Auth::user();

        $consultation = Consultation::with(['user', 'doctor', 'psychologist'])
            ->when($user->hasAnyRole(['doctor', 'psychologist']), function ($query) use ($user) {
                $query->where(function ($query) use ($user) {
                    $query->where('doctor_id', $user->id)
                        ->orWhere('psychologist_id', $user->id);
                });
            })
            ->paginate(10);

        return $consultation;
    }

    public function create(array $data, $userId)
    {
        $user = Auth::user();

        if ($user->hasRole('doctor')) {
            $foreignKey = 'doctor_id';
        } else {
            $foreignKey = 'psychologist_id';
        }

        $data[$foreignKey] = $user->id;

        $data['user_id'] = $userId;

        $consultation = Consultation::query()
            ->create($data);

        return $consultation;
    }

    public function getById($id)
    {
        return Consultation::with(['user', 'doctor', 'psychologist'])->findOrFail($id);
    }
}
