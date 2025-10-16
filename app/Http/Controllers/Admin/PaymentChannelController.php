<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Admin\PaymentChannelService;
use App\Http\Resources\Admin\Index\ChannelSettingResource;
use App\Http\Requests\Admin\Store\StoreChannelSettingRequest;
use App\Http\Requests\Admin\Update\UpdateChannelSettingRequest;

class PaymentChannelController extends Controller
{
    protected $PaymentChannelService;

    public function __construct(PaymentChannelService $PaymentChannelService)
    {
        $this->PaymentChannelService = $PaymentChannelService;
        $this->middleware(['permission:get payment channel'], ['only' => ['get']]);
        $this->middleware(['permission:index payment channel'], ['only' => ['index']]);
        $this->middleware(['permission:create payment channel'], ['only' => ['store']]);
        $this->middleware(['permission:update payment channel'], ['only' => ['update']]);
        $this->middleware(['permission:delete payment channel'], ['only' => ['destroy']]);
        $this->middleware(['permission:update payment channel status'], ['only' => ['updateStatus']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->input('search');

        $channel = $this->PaymentChannelService->search([], 10, $query, ['name']);

        return $this->PaymentChannelService->successPaginate(ChannelSettingResource::collection($channel), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreChannelSettingRequest $request)
    {
        $data = $request->validated();

        $channelSetting = $this->PaymentChannelService->createWithFileUpload($data, 'image');

        return $this->PaymentChannelService->success(new ChannelSettingResource($channelSetting), 201, 'Channel Setting Create Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function get(string $uuid)
    {
        $channelSetting = $this->PaymentChannelService->findByUuid($uuid);

        return $this->PaymentChannelService->success(new ChannelSettingResource($channelSetting), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateChannelSettingRequest $request, string $uuid)
    {
        $data = $request->validated();

        $channelSetting = $this->PaymentChannelService->updateWithFileUploadUuid($uuid, $data, 'image');

        return $this->PaymentChannelService->success(new ChannelSettingResource($channelSetting), 200, 'Channel Setting Updated Successfully');
    }

    /**
     * Update Status the specified resource in storage.
     */
    public function updateStatus(string $uuid)
    {
        $result = $this->PaymentChannelService->findByUuid($uuid);

        $event = $this->PaymentChannelService->updateChannelStatus($uuid);

        return $this->PaymentChannelService->success($event, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $uuid)
    {
        $this->PaymentChannelService->destroyByUuid($uuid);

        return $this->PaymentChannelService->success('', 200, 'Channel Setting Deleted Successfully');
    }
}
