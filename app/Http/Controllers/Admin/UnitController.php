<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Services\Admin\UnitService;
use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\Index\UnitResource;
use App\Http\Requests\Admin\Store\StoreUnitRequest;
use App\Http\Requests\Admin\Update\UpdateUnitRequest;
use App\Http\Resources\Admin\Detail\UnitDetailResource;
use App\Http\Resources\Admin\Update\UnitUpdateResource;

class UnitController extends Controller
{
    protected $unitService;

    public function __construct(UnitService $unitService)
    {
        $this->unitService = $unitService;
        $this->middleware(['permission:get unit'], ['only' => ['get']]);
        $this->middleware(['permission:index unit'], ['only' => ['index']]);
        $this->middleware(['permission:update unit'], ['only' => ['update']]);
        $this->middleware(['permission:delete unit'], ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->input('search', '');

        $events = $this->unitService->search(['brand', 'brand.company.user.userDetail', 'businessType:id,name', 'mediaUnits'], 10, $query, ['name']);

        return $this->unitService->successPaginate(UnitResource::collection($events), 200);
    }

    /**
     * Create the specified resource in storage.
     */
    public function store(StoreUnitRequest $storeUnitRequest)
    {
        $data = $storeUnitRequest->validated();

        $unit = $this->unitService->create($data);

        return $this->unitService->success(new UnitResource($unit), 201, 'Unit Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function get(string $uuid)
    {
        $result = $this->unitService->findByUuidWithRelation($uuid, ['brand', 'brand.company.user.userDetail', 'businessType:id,name', 'mediaUnits']);

        return $this->unitService->success(new UnitDetailResource($result), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUnitRequest $updateUnitRequest, string $uuid)
    {
        $data = $updateUnitRequest->validated();

        $unit = $this->unitService->updateByUuid($uuid, $data);

        return $this->unitService->success(new UnitUpdateResource($unit), 200, 'Unit Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $uuid)
    {
        $this->unitService->destroyWithFileMultipleUuid($uuid, 'unit_id', 'image');

        return $this->unitService->success('', 200, 'Unit Deleted Successfully');
    }
}
