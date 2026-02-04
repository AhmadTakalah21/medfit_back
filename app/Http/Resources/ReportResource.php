<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'age' => $this->age,
            'length' => $this->length,
            'weight_before_subscription' => $this->weight_before_subscription,
            'health_evaluation' => $this->health_evaluation,
            'psycology_evaluation' => $this->psycology_evaluation,
            'behavior_evaluation' => $this->behavior_evaluation,
            'current_weight' => $this->current_weight,
            'received_plans_count' => $this->received_plans_count,
            'coach_id' => $this->coach_id,
            'doctor_id' => $this->doctor_id,
            'dietitian_id' => $this->dietitian_id,
            'psychologist_id' => $this->psychologist_id
        ];
    }
}
