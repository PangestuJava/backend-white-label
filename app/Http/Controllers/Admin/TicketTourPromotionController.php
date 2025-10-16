<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\TicketTourPromotionService;
use App\Http\Requests\Admin\Store\StoreTicketTourPromotionRequest;
use App\Http\Resources\Admin\Create\TicketTourPromotionCreateResource;
use App\Http\Resources\Admin\Detail\TicketTourPromotionDetailResource;

class TicketTourPromotionController extends Controller
{
    protected $ticketTourPromotionService;

    public function __construct(TicketTourPromotionService $ticketTourPromotionService)
    {
        $this->ticketTourPromotionService = $ticketTourPromotionService;
        $this->middleware(['permission:get tour ticket promotion'], ['only' => ['get']]);
        $this->middleware(['permission:create tour ticket promotion'], ['only' => ['store']]);
        $this->middleware(['permission:delete tour ticket promotion'], ['only' => ['destroy']]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTicketTourPromotionRequest $request, int $id)
    {
        $data = $request->validated();

        $ticketTourPromotionService = $this->ticketTourPromotionService->createTicketTourPromotion($data, $id);

        return  $this->ticketTourPromotionService->success(new TicketTourPromotionCreateResource($ticketTourPromotionService), 201, 'Ticket Tour Promotion Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function get(int $id)
    {
        $ticketTourPromotionService = $this->ticketTourPromotionService->findById($id);

        return $this->ticketTourPromotionService->success(new TicketTourPromotionDetailResource($ticketTourPromotionService), 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $this->ticketTourPromotionService->destroyById($id);

        return $this->ticketTourPromotionService->success('', 200, 'Ticket Tour Promotion Deleted Successfully');
    }
}
