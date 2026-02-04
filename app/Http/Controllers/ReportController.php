<?php

namespace App\Http\Controllers;

use App\Http\Requests\Report\AddReportRequest;
use App\Http\Resources\ReportResource;
use App\Models\Report;
use App\Models\User;
use App\Services\ReportService;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    use ResponseTrait;

    public function __construct(protected ReportService $reportService)
    {
    }

    public function index()
    {
        //
    }

    public function store(AddReportRequest $request, $id)
    {
        $report = $this->reportService->create($request->validated(), $id);
        return $this->successResponse('report created successfully');
    }

    public function show(int $id)
    {
        $report = $this->reportService->show($id);
        if ($report) {
            return $this->dataSuccessResponse(
                'success',
                ReportResource::collection($report),
            );
        }
        return $this->notFoundResponse(error_number: 10);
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
