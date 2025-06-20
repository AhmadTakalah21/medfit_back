<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Offer\StoreOfferRequest;
use App\Http\Requests\Offer\UpdateOfferRequest;
use App\Http\Resources\OfferResource;
use App\Services\OfferService;

class OfferController extends Controller
{
    public function __construct(private OfferService $offerService)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $offers = $this->offerService->all(request()->input('per_page',20));
        $data = OfferResource::collection($offers);
        return $this->paginateSuccessResponse($data,'found Successfully',200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOfferRequest $request)
    {
        $data = $request->validated();
        $offer = $this->offerService->create($data);
        $data = OfferResource::make($offer);
        return $this->successResponse($data,"Successfully",200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $offer = $this->offerService->show($id);
        $data = OfferResource::make($offer);
        return $this->successResponse($data,"Found Successfully",200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOfferRequest $request, string $id)
    {
        $data = $request->validated();
        $offer = $this->offerService->update($id,$data);
        $data = OfferResource::make($offer);
        return $this->successResponse($data,"Updated Successfully",200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $delete = $this->offerService->destroy($id);
        if($delete == 0)
            return $this->messageErrorResponse("An error occurred in the operation",400);
        return $this->messageSuccessResponse("Deleted Successfully",200);
    }
}
