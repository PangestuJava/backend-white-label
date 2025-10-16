<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Update\UpdateTicketTourSpecialRequest;
use App\Services\Admin\TicketTourSpecialService;
use App\Http\Resources\Admin\Index\TicketTourSpecialResource;

class TicketTourSpecialController extends Controller
{
    protected $ticketTourSpecialService;

    public function __construct(TicketTourSpecialService $ticketTourSpecialService)
    {
        $this->ticketTourSpecialService = $ticketTourSpecialService;
        // $this->middleware(['permission:get ticket tour s'], ['only' => ['get']]);
        // $this->middleware(['permission:create ticket tour s'], ['only' => ['store']]);
        // $this->middleware(['permission:delete ticket tour s'], ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, string $uuid)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $ticket = $this->ticketTourSpecialService->searchTicketSpecial($uuid, [], '31', $startDate, $endDate);

        return $this->ticketTourSpecialService->successPaginate(TicketTourSpecialResource::collection($ticket), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTicketTourSpecialRequest $updateTicketTourSpecialRequest, string $id)
    {
        $data = $updateTicketTourSpecialRequest->validated();

        $ticketTourSpecial = $this->ticketTourSpecialService->updateTicketSpecial($id, $data);

        return $this->ticketTourSpecialService->success(new TicketTourSpecialResource($ticketTourSpecial), 200, 'Ticket Tour Special Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
