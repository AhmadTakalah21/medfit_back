<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Guideline\StoreGuidelineRequest;
use App\Http\Requests\Guideline\UpdateGuidelineRequest;
use App\Http\Resources\Guidline\GuidelineResource;
use App\Models\Guideline;
use App\Services\GuidelineService;
use Illuminate\Http\Request;

class GuidelineController extends Controller
{
    public function __construct(private GuidelineService $guidelineService) {}

    public function index(Request $request)
    {
        $guidelines = $this->guidelineService->getGuidelines($request->filter, $request);
        $data = GuidelineResource::collection($guidelines);
        return $this->paginateSuccessResponse(__('messages.done'), $data);
    }
    public function indexUser(Request $request)
    {
        $gu = Guideline::where('is_active', 1)->paginate($request->pre_page);

        return $this->paginateSuccessResponse(__('messages.done'), GuidelineResource::collection($gu));
    }
    public function store(StoreGuidelineRequest $request)
    {
        return $this->dataSuccessResponse(
            __('messages.created'),
            new GuidelineResource($this->guidelineService->create($request->validated()))
        );
    }

    public function show(Guideline $guideline)
    {
        return $this->dataSuccessResponse(
            __('messages.done'),
            new GuidelineResource($guideline->load('translations'))
        );
    }

    public function update(UpdateGuidelineRequest $request, Guideline $guideline)
    {
        return $this->dataSuccessResponse(
            __('messages.updated'),
            new GuidelineResource($this->guidelineService->update($guideline, $request->validated()))
        );
    }

    public function destroy(Guideline $guideline)
    {
        $delete = $this->guidelineService->destroy($guideline);
        if (!$delete)
            return $this->errorResponse(__('messages.general_error'), '', 500);
        return $this->successResponse(__('messages.deleted'));
    }
}
