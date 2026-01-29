<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class ConsultationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request)
    {
        $user = Auth::user();

        if ($user->hasRole('admin')) {
            return [
                'id' => $this->id,
                'user' => $this->user ?? new UserResource($this->user),
                'doctor' => $this->doctor ?? new UserResource($this->docrore),
                'psychologist' => $this->psychologist ?? new UserResource($this->psychologist),
                'medical_consultation' => $this->medical_consultation,
            ];
        }
        if ($user->hasRole('doctor')) {
            return [
                'user' => $this->user ?? new UserResource($this->user),
                'doctor' => $this->doctor ?? new UserResource($this->docrore),
                'medical_consultation' => $this->medical_consultation,
            ];
        }
        if ($user->hasRole('psychologist')) {
            return [
                'user' =>  new UserResource($this->user),
                'psychologist' => new UserResource($this->psychologist),
                'medical_consultation' => $this->medical_consultation,
            ];
        }
    }
}
