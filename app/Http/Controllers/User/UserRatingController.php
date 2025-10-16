<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\User\UserRatingService;
use App\Http\Requests\User\Store\StoreUserRatingRequest;
use App\Http\Requests\User\Update\UpdateUserRatingRequest;
use App\Http\Resources\User\Index\UserRatingResource;
use App\Http\Resources\User\Detail\UserRatingDetailResource;

class UserRatingController extends Controller
{
    protected $userRatingService;

    public function __construct(UserRatingService $userRatingService)
    {
        $this->userRatingService = $userRatingService;
        $this->middleware(['permission:get rating user'], ['only' => ['get']]);
        $this->middleware(['permission:index rating user'], ['only' => ['index']]);
        $this->middleware(['permission:create rating user'], ['only' => ['store']]);
        $this->middleware(['permission:update rating user'], ['only' => ['update']]);
        $this->middleware(['permission:delete rating user'], ['only' => ['destroy']]);
    }

    public function index()
    {
        $userRating = $this->userRatingService->getAllPaginate();

        return $this->userRatingService->successPaginate(UserRatingResource::collection($userRating), 200);
    }

    public function get(string $uuid)
    {
        $userRating = $this->userRatingService->findByUuid($uuid);

        $this->userRatingService->handleResourceNotExist($userRating);

        return $this->userRatingService->success(new UserRatingDetailResource($userRating), 200, '');
    }

    public function store(StoreUserRatingRequest $storeUserRatingRequest)
    {
        $data = $storeUserRatingRequest->validated();

        $userRating = $this->userRatingService->createWithFileUploadMultiple($data, 'rating_id', 'image');

        return $this->userRatingService->success(new UserRatingDetailResource($userRating), 201, 'Rating Created Successfully');
    }

    public function update(UpdateUserRatingRequest $updateUserRatingRequest, string $uuid)
    {
        $result = $this->userRatingService->findByUuid($uuid);

        $this->userRatingService->handleResourceNotExist($result);

        $data = $updateUserRatingRequest->validated();

        $userRating = $this->userRatingService->updateWithFileUploadMultipleUuid($uuid, $data, 'rating_id', 'image');

        return $this->userRatingService->success(new UserRatingDetailResource($userRating), 200, 'Rating Updated Successfully');
    }

    public function destroy(string $uuid)
    {
        $result = $this->userRatingService->findByUuid($uuid);

        $this->userRatingService->handleResourceNotExist($result);

        $this->userRatingService->destroyWithFileMultipleUuid($uuid, 'rating_id', 'image');

        return $this->userRatingService->success('', 200, 'Rating Deleted Successfully');
    }
}
