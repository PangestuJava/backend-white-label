<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Admin\CityDestinationService;
use App\Http\Resources\Admin\Index\CityDestinationResource;
use App\Http\Requests\Admin\Store\StoreCityDestinationRequest;
use App\Http\Requests\Admin\Update\UpdateCityDestinationRequest;

class CityDestinationController extends Controller
{
    protected $cityDestinationService;

    public function __construct(CityDestinationService $cityDestinationService)
    {
        $this->cityDestinationService = $cityDestinationService;
        $this->middleware(['permission:get city destination'], ['only' => ['get']]);
        $this->middleware(['permission:index city destination'], ['only' => ['index']]);
        $this->middleware(['permission:create city destination'], ['only' => ['store']]);
        $this->middleware(['permission:update city destination'], ['only' => ['update']]);
        $this->middleware(['permission:delete city destination'], ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $query = $request->input('search', '');

        $cityDestinations = $this->cityDestinationService->search([], 9, $query, ['name', 'country']);

        return $this->cityDestinationService->successPaginate(CityDestinationResource::collection($cityDestinations), 200);
    }

    public function store(StoreCityDestinationRequest $storeCityDestinationRequest)
    {
        $data = $storeCityDestinationRequest->validated();

        $cityDestination = $this->cityDestinationService->createWithFileUpload($data, 'image');

        return $this->cityDestinationService->success(new CityDestinationResource($cityDestination), 201, 'City Destination Created Successfully');
    }

    public function get(string $uuid)
    {
        $cityDestination = $this->cityDestinationService->findByUuid($uuid);

        $this->cityDestinationService->handleResourceNotExist($cityDestination);

        return $this->cityDestinationService->success(new CityDestinationResource($cityDestination), 200);
    }

    public function update(UpdateCityDestinationRequest $updateCityDestinationRequest, string $uuid)
    {
        $data = $updateCityDestinationRequest->validated();

        $cityDestination = $this->cityDestinationService->updateWithFileUploadUuid($uuid, $data, 'image');

        return $this->cityDestinationService->success(new CityDestinationResource($cityDestination), 200, 'City Destination Updated Successfully');
    }

    public function destroy(string $uuid)
    {
        $result = $this->cityDestinationService->findByUuid($uuid);

        $this->cityDestinationService->handleResourceNotExist($result);

        $this->cityDestinationService->destroyWithFileUuid($uuid, 'image');

        return $this->cityDestinationService->success('', 200, 'City Destination Deleted Successfully');
    }
}
