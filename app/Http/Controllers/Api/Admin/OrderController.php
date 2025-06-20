<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\StoreOrderRequest;
use App\Http\Requests\Order\UpdateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private OrderService $orderService)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = $this->orderService->all(request()->input('per_page',20));
        $data = OrderResource::collection($orders);
        return $this->paginateSuccessResponse($data,'found Successfully',200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrderRequest $request)
    {
        $data = $request->validated();
        $order = $this->orderService->create($data);
        $data = OrderResource::make($order);
        return $this->successResponse($data,"Successfully",200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $order = $this->orderService->show($id);
        $data = OrderResource::make($order);
        return $this->successResponse($data,"Found Successfully",200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOrderRequest $request, string $id)
    {
        $data = $request->validated();
        $order = $this->orderService->update($id,$data);
        $data = OrderResource::make($order);
        return $this->successResponse($data,"Updated Successfully",200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $delete = $this->orderService->destroy($id);
        if($delete == 0)
            return $this->messageErrorResponse("An error occurred in the operation",400);
        return $this->messageSuccessResponse("Deleted Successfully",200);
    }
}
