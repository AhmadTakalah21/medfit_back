<?php

namespace App\Http\Controllers;

use App\Http\Requests\Rating\StoreRatingRequest;
use App\Http\Resources\Rating\RatingResource;
use App\Models\Rating;
use App\Services\RatingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RatingController extends Controller
{
    public function __construct(protected RatingService $ratingService) {}
    public function index()
    {

        return $this->paginateSuccessResponse(
            __('messages.done'),
            RatingResource::collection(Rating::with('user')->latest()->paginate())
        );
    }

    public function store(StoreRatingRequest $request)
    {

        $rating = $this->ratingService->storeOrUpdate($request->all(), user());

        return $this->dataSuccessResponse(
            __('messages.done'),
            new RatingResource($rating)
        );
    }
}
