<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\AdvertisementResource;
use App\Services\AdvertisementService;
use Illuminate\Http\Request;

class AdvertisementController extends Controller
{
    public function __construct(private AdvertisementService $advertisementService) {}
    public function index(Request $request)
    {
        $request->merge(['filter.active' => 1]);
        $advertisements = $this->advertisementService->getAdvertisements($request->filter, $request);
        return $this->paginateSuccessResponse(__('messages.done'), AdvertisementResource::collection($advertisements));
    }
}
