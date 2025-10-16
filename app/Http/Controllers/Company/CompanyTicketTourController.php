<?php

namespace App\Http\Controllers\Company;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Company\CompanyTicketTourService;
use App\Http\Resources\Company\Index\TicketTourResource;
use App\Http\Requests\Company\Store\StoreTicketTourRequest;
use App\Http\Requests\Company\Update\UpdateTicketTourRequest;
use App\Http\Resources\Company\Create\TicketTourCreateResource;
use App\Http\Resources\Company\Detail\TicketTourDetailResource;

class CompanyTicketTourController extends Controller
{
    protected $ticketTourService;

    public function __construct(CompanyTicketTourService $ticketTourService)
    {
        $this->ticketTourService = $ticketTourService;
        $this->middleware(['permission:get tour ticket company'], ['only' => ['get']]);
        $this->middleware(['permission:index tour ticket company'], ['only' => ['index']]);
        $this->middleware(['permission:create tour ticket company'], ['only' => ['store']]);
        $this->middleware(['permission:update tour ticket company'], ['only' => ['update']]);
        $this->middleware(['permission:delete tour ticket company'], ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, string $uuid)
    {
        $query = $request->input('search', '');

        $ticketTourService = $this->ticketTourService->searchTicketTour($uuid, ['tourTicketOverview'], 10, $query);

        return $this->ticketTourService->successPaginate(TicketTourResource::collection($ticketTourService), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTicketTourRequest $request, string $uuid)
    {
        $data = $request->validated();

        $ticketTourService = $this->ticketTourService->createTicketTour($data, $uuid);

        return  $this->ticketTourService->success(new TicketTourCreateResource($ticketTourService), 201, 'Ticket Tour Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function get(int $id)
    {
        $ticketTourService = $this->ticketTourService->findByIdRelation($id, ['tourTicketOverview']);

        return $this->ticketTourService->success(new TicketTourDetailResource($ticketTourService), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTicketTourRequest $request, int $id)
    {
        $data = $request->validated();

        $ticketTourService = $this->ticketTourService->updateTicketTour($id, $data);

        return $this->ticketTourService->success(new TicketTourCreateResource($ticketTourService), 200, 'Ticket Tour Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $this->ticketTourService->deleteTicketTour($id);

        return $this->ticketTourService->success('', 200, 'Ticket Tour Deleted Successfully');
    }
}
