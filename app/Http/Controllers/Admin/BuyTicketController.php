<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Admin\BuyTicketService;
use App\Http\Requests\Admin\Store\StoreTicketBuyRequest;
use App\Http\Resources\Admin\Detail\BuyTicketDetailResource;
use App\Http\Resources\Admin\Create\StoreAdminBuyTicketResource;
use App\Http\Resources\Admin\Detail\OrderAdminBuyTicketDetailResource;
use App\Http\Requests\Admin\Update\UpdateAdminParticipantDetailRequest;
use App\Http\Resources\Admin\Detail\BuyTicketParticipantDetailResource;

class BuyTicketController extends Controller
{
    protected $buyTicketService;

    public function __construct(BuyTicketService $buyTicketService)
    {
        $this->buyTicketService = $buyTicketService;
        $this->middleware(['permission:index buy ticket'], ['only' => ['index']]);
        $this->middleware(['permission:get buy ticket'], ['only' => ['get']]);
        $this->middleware(['permission:create buy ticket'], ['only' => ['createTicket']]);
        $this->middleware(['permission:update buy ticket'], ['only' => ['updateParticipantDetails']]);
        $this->middleware(['permission:delete buy ticket'], ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, string $uuid)
    {
        $query = $request->input('search');

        $participants = $this->buyTicketService->searchParticipant($query, $uuid, ['classes', 'session']);

        return $this->buyTicketService->successPaginate(BuyTicketDetailResource::collection($participants), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function createTicket(StoreTicketBuyRequest $request, string $uuid)
    {
        $data = $request->validated();

        try {
            $participants = $this->buyTicketService->createTicket($data, $request->only('total_price'), $uuid);

            return $this->buyTicketService->success(new StoreAdminBuyTicketResource($participants), 201, 'Successfully');
        } catch (\Exception $e) {
            return $this->buyTicketService->error($e->getMessage(), 400);
        }
    }

    public function updateParticipantDetails(UpdateAdminParticipantDetailRequest $updateParticipantDetailRequest, string $eventUuid, string $uuid)
    {
        $data = $updateParticipantDetailRequest->validated();

        try {
            $eventTransaction = $this->buyTicketService->updateParticipantDetails($data, $eventUuid, $uuid);
            return $this->buyTicketService->success(new OrderAdminBuyTicketDetailResource($eventTransaction), 201, 'Participant Details Updated Successfully.');
        } catch (\Exception $e) {
            return $this->buyTicketService->error($e->getMessage(), 400);
        }
    }

    /**
     * Display the specified resource.
     */
    public function get(string $uuid)
    {
        $result = $this->buyTicketService->getAllParticipant($uuid);

        $this->buyTicketService->handleResourceNotExist($result);

        return $this->buyTicketService->success(BuyTicketParticipantDetailResource::collection($result), 200, 'Successfully');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $uuid)
    {
        $this->buyTicketService->destroyTicket($uuid);

        return $this->buyTicketService->success('', 200, 'Buy Ticket Deleted Successfully');
    }
}
