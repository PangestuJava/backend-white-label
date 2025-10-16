<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Services\Company\CompanyBuyTicketService;
use App\Http\Requests\Company\Index\IndexBuyTicketRequest;
use App\Http\Requests\Company\Store\StoreBuyTicketRequest;
use App\Http\Requests\Company\Update\UpdateBuyTicketRequest;
use App\Http\Resources\Company\Store\StoreBuyTicketResource;
use App\Http\Resources\Company\Index\BuyTicketDetailResource;
use App\Http\Resources\Company\Detail\DetailBuyTicketResource;
use App\Http\Resources\Company\Detail\DetailOrderBuyTicketResource;

class CompanyBuyTicketController extends Controller
{
    protected $buyTicketService;

    public function __construct(CompanyBuyTicketService $buyTicketService)
    {
        $this->buyTicketService = $buyTicketService;
        $this->middleware(['permission:get buy ticket company'], ['only' => ['get']]);
        $this->middleware(['permission:index buy ticket company'], ['only' => ['index']]);
        $this->middleware(['permission:create buy ticket company'], ['only' => ['createTicket']]);
        $this->middleware(['permission:delete buy ticket company'], ['only' => ['destroy']]);
        $this->middleware(['permission:update buy ticket company'], ['only' => ['updateParticipantDetails']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(IndexBuyTicketRequest $request, string $uuid)
    {
        $data = $request->validated();

        $participants = $this->buyTicketService->searchParticipant($data['search'] ?? null, $uuid, ['classes', 'session']);

        return $this->buyTicketService->successPaginate(BuyTicketDetailResource::collection($participants), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function createTicket(StoreBuyTicketRequest $request, string $uuid)
    {
        $data = $request->validated();

        try {
            $participants = $this->buyTicketService->createTicket($data, $request->only('total_price'), $uuid);

            return $this->buyTicketService->success(new StoreBuyTicketResource($participants), 201);
        } catch (\Exception $e) {
            return $this->buyTicketService->error($e->getMessage(), 400);
        }
    }

    public function updateParticipantDetails(UpdateBuyTicketRequest $updateParticipantDetailRequest, string $eventUuid, string $uuid)
    {
        $data = $updateParticipantDetailRequest->validated();

        try {
            $eventTransaction = $this->buyTicketService->updateParticipantDetails($data, $eventUuid, $uuid);
            return $this->buyTicketService->success(new DetailOrderBuyTicketResource($eventTransaction), 201, 'Participant Details Updated Successfully.');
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

        return $this->buyTicketService->success(DetailBuyTicketResource::collection($result), 200);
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
