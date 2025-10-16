<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\Store\StoreUserReportRatingRequest;
use App\Http\Requests\User\Update\UpdateUserReportRatingRequest;
use App\Services\User\UserReportRatingService;
use App\Http\Resources\User\Index\UserReportRatingResource;

class UserReportRatingController extends Controller
{
    protected $userReportRatingService;

    public function __construct(UserReportRatingService $userReportRatingService)
    {
        $this->userReportRatingService = $userReportRatingService;
        $this->middleware(['permission:get report rating user'], ['only' => ['get']]);
        $this->middleware(['permission:index report rating user'], ['only' => ['index']]);
        $this->middleware(['permission:create report rating user'], ['only' => ['store']]);
        $this->middleware(['permission:update report rating user'], ['only' => ['update']]);
        $this->middleware(['permission:delete report rating user'], ['only' => ['destroy']]);
    }

    public function index()
    {
        $userReportRating = $this->userReportRatingService->getAllPaginate();

        return $this->userReportRatingService->successPaginate(UserReportRatingResource::collection($userReportRating), 200);
    }

    public function store(StoreUserReportRatingRequest $storeUserReportRatingRequest)
    {
        $data = $storeUserReportRatingRequest->validated();

        $userReportRating = $this->userReportRatingService->create($data);

        return $this->userReportRatingService->success(new UserReportRatingResource($userReportRating), 201, 'Report Created Successfully');
    }

    public function get(string $uuid)
    {
        $userReportRating = $this->userReportRatingService->findByUuid($uuid);

        $this->userReportRatingService->handleResourceNotExist($userReportRating);

        return $this->userReportRatingService->success(new UserReportRatingResource($userReportRating), 200);
    }

    public function update(UpdateUserReportRatingRequest $updateUserReportRatingRequest, string $uuid)
    {
        $result = $this->userReportRatingService->findByUuid($uuid);

        $this->userReportRatingService->handleResourceNotExist($result);

        $data = $updateUserReportRatingRequest->validated();

        $userReportRating = $this->userReportRatingService->updateByUuid($uuid, $data);

        return $this->userReportRatingService->success(new UserReportRatingResource($userReportRating), 200, 'Report Updated Successfully');
    }

    public function destroy(string $uuid)
    {
        $result = $this->userReportRatingService->findByUuid($uuid);

        $this->userReportRatingService->handleResourceNotExist($result);

        $userReportRating = $this->userReportRatingService->destroyByUuid($uuid);

        return $this->userReportRatingService->success('', 200, 'Report Deleted Successfully');
    }
}
