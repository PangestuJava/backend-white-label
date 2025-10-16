<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Admin\EventVoucherService;
use App\Http\Resources\Admin\Index\EventVoucherResource;
use App\Http\Requests\Admin\Store\StoreEventVoucherRequest;
use App\Http\Requests\Admin\Update\UpdateEventVoucherRequest;

class EventVoucherController extends Controller
{
    protected $eventVoucherService;

    public function __construct(EventVoucherService $eventVoucherService)
    {
        $this->eventVoucherService = $eventVoucherService;
        $this->middleware(['permission:get event voucher'], ['only' => ['get']]);
        $this->middleware(['permission:index event voucher'], ['only' => ['index']]);
        $this->middleware(['permission:create event voucher'], ['only' => ['store']]);
        $this->middleware(['permission:update event voucher'], ['only' => ['update']]);
        $this->middleware(['permission:delete event voucher'], ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, string $uuid)
    {
        $query = $request->input('search');

        $vouchers = $this->eventVoucherService->searchEventVouchers($query, $uuid);

        return $this->eventVoucherService->successPaginate(EventVoucherResource::collection($vouchers), 200, 'Successfully');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEventVoucherRequest $storeEventVoucherRequest, string $uuid)
    {
        $data = $storeEventVoucherRequest->validated();

        $eventVoucher = $this->eventVoucherService->createEventVoucher($data, $uuid);

        return $this->eventVoucherService->success(new EventVoucherResource($eventVoucher), 201, 'Event Voucher Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function get(string $uuid)
    {
        $eventVoucher = $this->eventVoucherService->findByUuid($uuid);

        $this->eventVoucherService->handleResourceNotExist($eventVoucher);

        return $this->eventVoucherService->success(new EventVoucherResource($eventVoucher), 200, 'Successfully');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEventVoucherRequest $updateEventVoucherRequest, string $uuid)
    {
        $data = $updateEventVoucherRequest->validated();

        $event = $this->eventVoucherService->updateEventVoucher($data, $uuid);

        return $this->eventVoucherService->success(new EventVoucherResource($event), 200, 'Event Voucher Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $uuid)
    {
        $this->eventVoucherService->deleteEventVoucher($uuid);

        return $this->eventVoucherService->success('', 200, 'Event Voucher Deleted Successfully');
    }
}
