<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Advertisement\StoreAdvertisementRequest;
use App\Http\Requests\Advertisement\UpdateAdvertisementRequest;
use App\Http\Resources\AdvertisementResource;
use App\Services\AdvertisementService;
use Illuminate\Http\Request;

class AdvertisementController extends Controller
{
        public function __construct(private AdvertisementService $advertisementService)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $advertisements = $this->advertisementService->showAll(request()->input('per_page',20));
        $data = AdvertisementResource::collection($advertisements);
        return $this->successResponse($data,'found Successfully',200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAdvertisementRequest $request)
    {
        $data = $request->validated();
        $item = $this->advertisementService->create($data);
        $data = AdvertisementResource::make($item);
        return $this->successResponse($data,"Successfully",200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = $this->advertisementService->show($id);
        $data = AdvertisementResource::make($user);
        return $this->successResponse($data,"Found Successfully",200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAdvertisementRequest $request, string $id)
    {
        $data = $request->validated();
        $user = $this->advertisementService->update($id,$data);
        $data = AdvertisementResource::make($user);
        return $this->successResponse($data,"Updated Successfully",200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $delete = $this->advertisementService->destroy($id);
        if($delete == 0)
            return $this->messageErrorResponse("An error occurred in the operation",400);
        return $this->messageSuccessResponse("Deleted Successfully",200);
    }
}
