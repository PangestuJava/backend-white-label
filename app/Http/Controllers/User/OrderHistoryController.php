<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\User\OrderHistoryService;
use App\Http\Resources\User\Index\OrderHistoryTourResource;
use App\Http\Resources\User\Index\OrderHistoryEventResource;
use App\Http\Resources\User\Detail\OrderHistoryDetailTourResource;
use App\Http\Resources\User\Detail\OrderHistoryDetailEventResource;

class OrderHistoryController extends Controller
{

    protected $orderHistoryService;

    public function __construct(OrderHistoryService $orderHistoryService)
    {
        $this->orderHistoryService = $orderHistoryService;
        $this->middleware(['permission:get order history'], ['only' => ['get']]);
        $this->middleware(['permission:index order history'], ['only' => ['index']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function indexEvent(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $orderHistory = $this->orderHistoryService->orderHistoryEvent(['transactions', 'event'], $search, $status);

        return $this->orderHistoryService->success(OrderHistoryEventResource::collection($orderHistory), 200);
    }

    /**
     * Display the specified resource.
     */
    public function getEvent(string $uuid)
    {
        $orderHistory = $this->orderHistoryService->orderDetailEvent($uuid, ['transactions', 'participants', 'event', 'user', 'participants.classes', 'eventVoucher']);

        return $this->orderHistoryService->success(new OrderHistoryDetailEventResource($orderHistory), 200);
    }

    /**
     * Display a listing of the resource.
     */
    public function indexTour(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $orderHistory = $this->orderHistoryService->orderHistoryTour(['transaction', 'tour'], $search, $status);

        return $this->orderHistoryService->success(OrderHistoryTourResource::collection($orderHistory), 200);
    }

    /**
     * Display the specified resource.
     */
    public function getTour(string $uuid)
    {
        $orderHistory = $this->orderHistoryService->orderDetailTour($uuid, ['transaction', 'tourParticipants', 'tour', 'user', 'tourParticipants', 'tourVoucher']);

        return $this->orderHistoryService->success(new OrderHistoryDetailTourResource($orderHistory), 200);
    }
}
