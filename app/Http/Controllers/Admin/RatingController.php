<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Admin\RatingService;
use App\Http\Resources\Admin\Index\RatingResource;
use App\Http\Requests\Admin\Update\UpdateRatingRequest;
use App\Http\Resources\Admin\Detail\RatingDetailResource;

class RatingController extends Controller
{
    protected $ratingService;
    public function __construct(RatingService $ratingService)
    {
        $this->ratingService = $ratingService;
        $this->middleware(['permission:get rating admin'], ['only' => ['get']]);
        $this->middleware(['permission:index rating admin'], ['only' => ['index']]);
        $this->middleware(['permission:create rating admin'], ['only' => ['store']]);
        $this->middleware(['permission:update rating admin'], ['only' => ['update']]);
        $this->middleware(['permission:delete rating admin'], ['only' => ['destroy']]);
    }

    public function index()
    {
        $rating = $this->ratingService->getAllPaginate(['unit', 'user']);

        return $this->ratingService->successPaginate(RatingResource::collection($rating), 200);
    }

    public function store(Request $request)
    {
        //
    }

    public function get(string $uuid)
    {
        $rating = $this->ratingService->findByUuid($uuid);

        $this->ratingService->handleResourceNotExist($rating);

        return $this->ratingService->success(new RatingDetailResource($rating), 200, '');
    }

    public function update(UpdateRatingRequest $updateRatingRequest, string $uuid)
    {
        $result = $this->ratingService->findByUuid($uuid);

        $this->ratingService->handleResourceNotExist($result);

        $data = $updateRatingRequest->validated();

        $rating = $this->ratingService->updateByUuid($uuid, $data);

        return $this->ratingService->success(new RatingDetailResource($rating), 200, 'Rating Updated Successfully');
    }

    public function destroy(string $uuid)
    {
        $result = $this->ratingService->findByUuid($uuid);

        $this->ratingService->handleResourceNotExist($result);

        $rating = $this->ratingService->destroyByUuid($uuid);

        return $this->ratingService->success('', 200, 'Rating Deleted Successfully');
    }
}
