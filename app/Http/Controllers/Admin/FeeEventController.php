<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Services\Admin\FeeService;
use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\Index\FeeResource;
use App\Http\Requests\Admin\Store\StoreFeeEventRequest;
use App\Http\Requests\Admin\Update\UpdateFeeEventRequest;

class FeeEventController extends Controller
{
    protected $feeService;

    public function __construct(FeeService $feeService)
    {
        $this->feeService = $feeService;
        $this->middleware(['permission:get fee event'], ['only' => ['get']]);
        $this->middleware(['permission:index fee event'], ['only' => ['index']]);
        $this->middleware(['permission:create fee event'], ['only' => ['store']]);
        $this->middleware(['permission:update fee event'], ['only' => ['update']]);
        $this->middleware(['permission:delete fee event'], ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->input('search', '');

        $feeEvent = $this->feeService->searchEvent([], 10, $query, ['name']);

        return $this->feeService->successPaginate(FeeResource::collection($feeEvent), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFeeEventRequest $request)
    {
        $data = $request->validated();

        $storeFee = $this->feeService->create($data);

        return  $this->feeService->success(new FeeResource($storeFee), 201, 'Fee Event Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function get(string $uuid)
    {
        $getFee = $this->feeService->findByUuid($uuid);

        return $this->feeService->success(new FeeResource($getFee), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFeeEventRequest $request, string $uuid)
    {
        $data = $request->validated();

        $updateFee = $this->feeService->updateByUuid($uuid, $data);

        return $this->feeService->success(new FeeResource($updateFee), 200, 'Fee Event Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $uuid)
    {
        $this->feeService->destroyByUuid($uuid);

        return $this->feeService->success('', 200, 'Fee Event Deleted Successfully');
    }
}
