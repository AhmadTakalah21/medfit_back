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
            ->where('doctor_id', $user->id)
            ->orWhere('psychologist_id', $user->id)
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
}
