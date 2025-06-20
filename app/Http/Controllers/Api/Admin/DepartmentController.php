<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Department\StoreDepartmentRequest;
use App\Http\Requests\Department\UpdateDepartmentRequest;
use App\Http\Resources\DepartmentResource;
use App\Services\DepartmentService;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
        public function __construct(private DepartmentService $departmentService)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $departments = $this->departmentService->all(request()->input('per_page',20));
        $data = DepartmentResource::collection($departments);
        return $this->successResponse($data,'found Successfully',200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDepartmentRequest $request)
    {
        $data = $request->validated();
        $department = $this->departmentService->create($data);
        $data = DepartmentResource::make($department);
        return $this->successResponse($data,"Successfully",200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $department = $this->departmentService->show($id);
        $data = DepartmentResource::make($department);
        return $this->successResponse($data,"Found Successfully",200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDepartmentRequest $request, string $id)
    {
        $data = $request->validated();
        $department = $this->departmentService->update($id,$data);
        $data = DepartmentResource::make($department);
        return $this->successResponse($data,"Updated Successfully",200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $delete = $this->departmentService->destroy($id);
        if($delete == 0)
            return $this->messageErrorResponse("An error occurred in the operation",400);
        return $this->messageSuccessResponse("Deleted Successfully",200);

    }
}
