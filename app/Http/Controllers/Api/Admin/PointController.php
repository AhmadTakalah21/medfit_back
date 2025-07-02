<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\PointResource;
use App\Services\PointService;
use Illuminate\Http\Request;

class PointController extends Controller
{
    public function __construct(private PointService $pointService)
    {
    }

    public function showUserPoint($id)
    {
        $point = $this->pointService->showUserPoints($id);
        $data = PointResource::make($point);
        return $this->dataSuccessResponse(__('messages.done'), $data);

    }
}
