<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\LevelResource;
use App\Services\LevelService;
use Illuminate\Http\Request;

class LevelController extends Controller
{
    public function __construct(private LevelService $levelService) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $levels = $this->levelService->all($request->all(), $request);
        $data = LevelResource::collection($levels);
        return $this->paginateSuccessResponse(__('messages.done'), $data);
    }
}
