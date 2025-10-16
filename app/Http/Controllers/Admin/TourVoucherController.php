<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Admin\TourVoucherService;
use App\Http\Requests\Admin\Index\TourVoucherRequest;
use App\Http\Resources\Admin\Index\TourVoucherResource;
use App\Http\Requests\Admin\Store\StoreTourVoucherRequest;
use App\Http\Requests\Admin\Update\UpdateTourVoucherRequest;

class TourVoucherController extends Controller
{
    protected $tourVoucherService;

    public function __construct(TourVoucherService $tourVoucherService)
    {
        $this->tourVoucherService = $tourVoucherService;
        $this->middleware(['permission:get tour voucher'], ['only' => ['get']]);
        $this->middleware(['permission:index tour voucher'], ['only' => ['index']]);
        $this->middleware(['permission:create tour voucher'], ['only' => ['store']]);
        $this->middleware(['permission:update tour voucher'], ['only' => ['update']]);
        $this->middleware(['permission:delete tour voucher'], ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(TourVoucherRequest $request, string $uuid)
    {
        $data = $request->validated();

        $vouchers = $this->tourVoucherService->searchTourVouchers($data['search'] ?? null, $uuid);

        return $this->tourVoucherService->successPaginate(TourVoucherResource::collection($vouchers), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTourVoucherRequest $request, string $uuid)
    {
        $data = $request->validated();

        $tourVoucher = $this->tourVoucherService->createTourVoucher($data, $uuid);

        return $this->tourVoucherService->success(new TourVoucherResource($tourVoucher), 201, 'Tour Voucher Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function get(string $uuid)
    {
        $eventVoucher = $this->tourVoucherService->findByUuid($uuid);

        $this->tourVoucherService->handleResourceNotExist($eventVoucher);

        return $this->tourVoucherService->success(new TourVoucherResource($eventVoucher), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTourVoucherRequest $request, string $uuid)
    {
        $data = $request->validated();

        $event = $this->tourVoucherService->updateTourVoucher($data, $uuid);

        return $this->tourVoucherService->success(new TourVoucherResource($event), 200, 'Tour Voucher Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $uuid)
    {
        $this->tourVoucherService->deleteTourVoucher($uuid);

        return $this->tourVoucherService->success('', 200, 'Tour Voucher Deleted Successfully');
    }
}
