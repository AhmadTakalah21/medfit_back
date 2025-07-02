<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Advertisement\StoreAdvertisementRequest;
use App\Http\Requests\Advertisement\UpdateAdvertisementRequest;
use App\Http\Resources\AdvertisementResource;
use App\Models\Advertisement;
use App\Services\AdvertisementService;
use Illuminate\Http\Request;

class AdvertisementController extends Controller
{
    public function __construct(private AdvertisementService $advertisementService) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $advertisements = $this->advertisementService->getAdvertisements($request->filter, $request);
        $data = AdvertisementResource::collection($advertisements);
        return $this->paginateSuccessResponse(__('messages.done'), $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAdvertisementRequest $request)
    {
        return $this->dataSuccessResponse(
            __('messages.created'),
            new AdvertisementResource($this->advertisementService->create($request->validated()))
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Advertisement $advertisement)
    {
        return $this->dataSuccessResponse(
            __('messages.done'),
            new AdvertisementResource($advertisement->load('currentTranslation'))
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAdvertisementRequest $request, Advertisement $advertisement)
    {
        return $this->dataSuccessResponse(
            __('messages.updated'),
            new AdvertisementResource($this->advertisementService->update($advertisement, $request->validated()))
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Advertisement $advertisement)
    {
        $delete = $this->advertisementService->destroy($advertisement);
        if ($delete == 0)
            return $this->errorResponse(__('messages.general_error'), '', 500);
        return $this->successResponse(__('messages.deleted'));
    }
}
