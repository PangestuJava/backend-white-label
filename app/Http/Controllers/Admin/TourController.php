<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Services\Admin\TourService;
use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\Index\TourResource;
use App\Http\Requests\Admin\Store\StoreTourRequest;
use App\Http\Requests\Admin\Update\UpdateTourRequest;
use App\Http\Resources\Admin\Index\TourIndexResource;
use App\Http\Requests\Admin\Store\StoreTourImageRequest;

class TourController extends Controller
{
    protected $tourService;

    public function __construct(TourService $tourService)
    {
        $this->tourService = $tourService;
        $this->middleware(['permission:get tour'], ['only' => ['get']]);
        $this->middleware(['permission:index tour'], ['only' => ['index']]);
        $this->middleware(['permission:create tour'], ['only' => ['store']]);
        $this->middleware(['permission:update tour'], ['only' => ['update']]);
        $this->middleware(['permission:delete tour'], ['only' => ['destroy']]);
        $this->middleware(['permission:update tour status'], ['only' => ['updateStatus']]);
    }

    public function index(Request $request)
    {
        $query = $request->input('search', '');

        $tour = $this->tourService->search(['brand', 'tourTypes', 'users', 'users.userDetail', 'rundowns', 'mediaTours', 'cityDestinations'], 10, $query, ['name', 'slug']);

        return $this->tourService->successPaginate(TourIndexResource::collection($tour), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTourRequest $request)
    {
        $data = $request->validated();

        $tour = $this->tourService->storeTour($data);

        return  $this->tourService->success(new TourResource($tour), 201, 'Tour Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function get(string $uuid)
    {
        $tour = $this->tourService->findByUuidWithRelation($uuid, ['brand', 'tourTypes', 'users', 'users.userDetail', 'rundowns', 'mediaTours', 'cityDestinations']);

        return $this->tourService->success(new TourResource($tour), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTourRequest $request, string $uuid)
    {
        $data = $request->validated();

        $tour = $this->tourService->updateTour($uuid, $data);

        return $this->tourService->success(new TourResource($tour), 200, 'Tour Updated Successfully');
    }

    /**
     * Update Status the specified resource in storage.
     */
    public function updateStatus(string $uuid)
    {
        $result = $this->tourService->findByUuid($uuid);

        $this->tourService->handleResourceNotExist($result);

        $event = $this->tourService->updateEventStatus($uuid);

        return $this->tourService->success($event, 200, 'Tour Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $uuid)
    {
        $this->tourService->destroyByUuid($uuid);

        return $this->tourService->success('', 200, 'Tour Deleted Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroyRundown(int $id)
    {
        $this->tourService->destroyRundown($id);

        return $this->tourService->success('', 200, 'Rundown Deleted Successfully');
    }

    public function deleteImageById(string $uuid, int $imageId)
    {
        $tour = $this->tourService->deleteImageById($uuid, $imageId);

        return $this->tourService->success(new TourResource($tour), 200, 'Image Deleted Successfully');
    }

    public function createImage(StoreTourImageRequest $storeTourImageRequest, string $uuid)
    {
        $data = $storeTourImageRequest->validated();

        $tour = $this->tourService->createImage($uuid, $data['images']);

        return $this->tourService->success(new TourResource($tour), 201, 'Images Added Successfully');
    }
}
