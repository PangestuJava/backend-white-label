<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Services\Company\CompanyBrandService;
use App\Http\Resources\Company\Index\BrandResource;
use App\Http\Requests\Company\Index\IndexBrandRequest;
use App\Http\Requests\Company\Store\StoreBrandRequest;
use App\Http\Requests\Company\Update\UpdateBrandRequest;

class CompanyBrandController extends Controller
{
    protected $brandService;

    public function __construct(CompanyBrandService $brandService)
    {
        $this->brandService = $brandService;
        $this->middleware(['permission:get brand company'], ['only' => ['get']]);
        $this->middleware(['permission:index brand company'], ['only' => ['index']]);
        $this->middleware(['permission:create brand company'], ['only' => ['store']]);
        $this->middleware(['permission:update brand company'], ['only' => ['update']]);
        $this->middleware(['permission:delete brand company'], ['only' => ['destroy']]);
        $this->middleware(['permission:update brand status company'], ['only' => ['updateStatus']]);
    }

    public function index(IndexBrandRequest $request)
    {
        $query = $request->validated();

        $brands = $this->brandService->searchBrand(['company'], 10, $query['search'] ?? null, ['name']);

        return $this->brandService->successPaginate(BrandResource::collection($brands), 200);
    }

    public function store(StoreBrandRequest $storeBrandRequest)
    {
        $data = $storeBrandRequest->validated();

        $brands = $this->brandService->createBrand($data);

        return $this->brandService->success(new BrandResource($brands), 201, 'Brand Created Successfully');
    }

    public function get(string $uuid)
    {
        $brands = $this->brandService->findByUuid($uuid);

        return $this->brandService->success(new BrandResource($brands), 200);
    }

    public function update(UpdateBrandRequest $updateBrandRequest, string $uuid)
    {
        $data = $updateBrandRequest->validated();

        $brands = $this->brandService->updateBrand($uuid, $data);

        return $this->brandService->success($brands, 200, 'Brand Updated Successfully');
    }

    public function destroy(string $uuid)
    {
        $this->brandService->destroyWithFileUuid($uuid, 'image');

        return $this->brandService->success('', 200, 'Brand Deleted Successfully');
    }

    public function updateStatus(string $uuid)
    {
        $event = $this->brandService->updateBrandStatus($uuid);

        return $this->brandService->success($event, 200, 'Event Updated Successfully');
    }
}
