<?php

namespace App\Http\Controllers\Admin;


use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Admin\BusinessTypeService;
use App\Http\Resources\Admin\Index\BusinessTypeResource;
use App\Http\Requests\Admin\Store\StoreBusinessTypeRequest;
use App\Http\Requests\Admin\Update\UpdateBusinessTypeRequest;

class BusinessTypeController extends Controller
{
    protected $businessTypeService;

    public function __construct(BusinessTypeService $businessTypeService)
    {
        $this->businessTypeService = $businessTypeService;
        $this->middleware(['permission:index business type'], ['only' => ['index']]);
        $this->middleware(['permission:get business type'], ['only' => ['get']]);
        $this->middleware(['permission:create business type'], ['only' => ['store']]);
        $this->middleware(['permission:update business type'], ['only' => ['update']]);
        $this->middleware(['permission:delete business type'], ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $query = $request->input('search', '');

        $businessTypes = $this->businessTypeService->search([], 10, $query, ['name']);

        return $this->businessTypeService->successPaginate(BusinessTypeResource::collection($businessTypes), 200);
    }

    public function store(StoreBusinessTypeRequest $request)
    {
        $data = $request->validated();

        $businessType = $this->businessTypeService->create($data);

        return $this->businessTypeService->success(new BusinessTypeResource($businessType), 201, 'Business Type Created Successfully');
    }

    public function get(int $id)
    {
        $businessType = $this->businessTypeService->findById($id);

        return $this->businessTypeService->success(new BusinessTypeResource($businessType), 200);
    }

    public function update(UpdateBusinessTypeRequest $request, int $id)
    {
        $data = $request->validated();

        $businessType = $this->businessTypeService->updateById($id, $data);

        return $this->businessTypeService->success(new BusinessTypeResource($businessType), 200, 'Business Type Updated Successfully');
    }

    public function destroy(int $id)
    {
        $this->businessTypeService->destroyById($id);

        return $this->businessTypeService->success('', 200, 'Business Type Deleted Successfully');
    }
}
