<?php

namespace App\Http\Controllers\Admin;

use App\Models\LimitTransaction;
use App\Http\Controllers\Controller;
use App\Services\Admin\LimitTransactionService;
use App\Http\Resources\Admin\Index\LimitTransactionResource;
use App\Http\Requests\Admin\Store\StoreLimitTransactionRequest;
use App\Http\Requests\Admin\Update\UpdateLimitTransactionRequest;

class LimitTransactionController extends Controller
{
    protected $limitTransactionService;

    public function __construct(LimitTransactionService $limitTransactionService)
    {
        $this->limitTransactionService = $limitTransactionService;
        $this->middleware(['permission:index limit transaction'], ['only' => ['index']]);
        $this->middleware(['permission:create limit transaction'], ['only' => ['store']]);
        $this->middleware(['permission:update limit transaction'], ['only' => ['update']]);
        $this->middleware(['permission:delete limit transaction'], ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $limitTransaction = $this->limitTransactionService->getAll();

        return $this->limitTransactionService->success(LimitTransactionResource::collection($limitTransaction), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLimitTransactionRequest $request)
    {
        $this->limitTransactionService->handleErrorCondition(LimitTransaction::exists(), 'Limit transaction already exists.');

        $data = $request->validated();

        $eventVoucher = $this->limitTransactionService->create($data);

        return $this->limitTransactionService->success(new LimitTransactionResource($eventVoucher), 201, 'Limit Transaction Created Successfully');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLimitTransactionRequest $request, string $uuid)
    {
        $data = $request->validated();

        $event = $this->limitTransactionService->updateByUuid($uuid, $data);

        return $this->limitTransactionService->success(new LimitTransactionResource($event), 200, 'Limit Transaction Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $uuid)
    {
        $this->limitTransactionService->destroyByUuid($uuid);

        return $this->limitTransactionService->success('', 200, 'Limit Transaction Deleted Successfully');
    }
}
