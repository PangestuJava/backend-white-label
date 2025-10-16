<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Services\Company\CompanyTourService;
use App\Http\Resources\Company\Index\TourResource;
use App\Http\Requests\Company\Index\IndexTourRequest;
use App\Http\Requests\Company\Store\StoreTourRequest;
use App\Http\Requests\Company\Update\UpdateTourRequest;
use App\Http\Resources\Company\Detail\DetailTourResource;

class CompanyTourController extends Controller
{
    protected $tourService;

    public function __construct(CompanyTourService $tourService)
    {
        $this->tourService = $tourService;
        $this->middleware(['permission:get tour company'], ['only' => ['get']]);
        $this->middleware(['permission:index tour company'], ['only' => ['index']]);
        $this->middleware(['permission:create tour company'], ['only' => ['store']]);
        $this->middleware(['permission:update tour company'], ['only' => ['update']]);
        $this->middleware(['permission:delete tour company'], ['only' => ['destroy']]);
        $this->middleware(['permission:update tour status company'], ['only' => ['updateStatus']]);
    }

    public function index(IndexTourRequest $request)
    {
        $query = $request->validated();

        $tour = $this->tourService->search(['brand', 'tourTypes', 'users', 'users.userDetail', 'rundowns', 'mediaTours', 'cityDestinations'], 10, $query['search'] ?? null, ['name', 'slug']);

        return $this->tourService->successPaginate(TourResource::collection($tour), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTourRequest $request)
    {
        $data = $request->validated();

        $tour = $this->tourService->storeTour($data);

        return  $this->tourService->success(new DetailTourResource($tour), 201, 'Tour Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function get(string $uuid)
    {
        $tour = $this->tourService->findByUuidWithRelation($uuid, ['brand', 'tourTypes', 'users', 'users.userDetail', 'rundowns', 'mediaTours', 'cityDestinations']);

        return $this->tourService->success(new DetailTourResource($tour), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTourRequest $request, string $uuid)
    {
        $data = $request->validated();

        $tour = $this->tourService->updateTour($uuid, $data);

        return $this->tourService->success(new DetailTourResource($tour), 200, 'Tour Updated Successfully');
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
}
