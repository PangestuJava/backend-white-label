<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\BrandService;
use App\Http\Resources\Admin\Index\BrandResource;
use App\Http\Requests\Admin\Index\IndexBrandRequest;
use App\Http\Requests\Admin\Store\StoreBrandRequest;
use App\Http\Requests\Admin\Update\UpdateBrandRequest;
use App\Http\Resources\Admin\Detail\BrandDetailResource;

class BrandController extends Controller
{
    protected $brandService;

    public function __construct(BrandService $brandService)
    {
        $this->brandService = $brandService;
        $this->middleware(['permission:index brand'], ['only' => ['index']]);
        $this->middleware(['permission:create brand'], ['only' => ['store']]);
        $this->middleware(['permission:update brand'], ['only' => ['update']]);
        $this->middleware(['permission:delete brand'], ['only' => ['destroy']]);
        $this->middleware(['permission:update brand status'], ['only' => ['updateStatus']]);
    }

    public function index(IndexBrandRequest $request, string $uuid)
    {
        $query = $request->validated();

        $brands = $this->brandService->searchBrand(['company'], 10, $query['search'] ?? null, ['name'], $uuid);

        return $this->brandService->successPaginate(BrandResource::collection($brands), 200);
    }

    public function store(StoreBrandRequest $storeBrandRequest, string $uuid)
    {
        $data = $storeBrandRequest->validated();

        $brands = $this->brandService->createBrand($data, $uuid);

        return $this->brandService->success(new BrandDetailResource($brands), 201, 'Brand Created Successfully');
    }

    public function update(UpdateBrandRequest $updateBrandRequest, string $uuid)
    {
        $data = $updateBrandRequest->validated();

        $brands = $this->brandService->updateBrand($uuid, $data);

        return $this->brandService->success(new BrandDetailResource($brands), 200, 'Brand Updated Successfully');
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
