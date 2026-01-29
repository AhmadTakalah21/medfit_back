<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Consultation\AddConsultationRequest;
use App\Http\Resources\ConsultationResource;
use App\Models\Consultation;
use App\Services\ConsultationService;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConsultationController extends Controller
{
    use ResponseTrait;

    public function __construct(protected ConsultationService $consultationService)
    {
    }

    public function index()
    {
        $consultation = $this->consultationService->all();
        return $this->paginateSuccessResponse(
            __('messages.created'),
            ConsultationResource::collection($consultation)
        );
    }

    public function store(AddConsultationRequest $request, int $userId)
    {
        $consultation = $this->consultationService->create($request->validated(), $userId);
        return $this->dataSuccessResponse(__('messages.done'), $consultation);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return $this->successResponse(
            $this->consultationService->getById($id),
        );
    }

    public function update(Request $request, string $id)
    {
        //
    }


    public function destroy(string $id)
    {
        //
    }
}
