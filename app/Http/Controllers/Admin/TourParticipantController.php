<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\TourParticipantService;
use App\Http\Resources\Admin\Index\TourParticipantResource;
use App\Http\Requests\Admin\Index\IndexTourParticipantRequest;
use App\Http\Requests\Company\Update\UpdateTourParticipantRequest;

class TourParticipantController extends Controller
{
    protected $participantService;

    public function __construct(TourParticipantService $participantService)
    {
        $this->participantService = $participantService;
        // $this->middleware(['permission:index participant'], ['only' => ['index']]);
        // $this->middleware(['permission:export participant'], ['only' => ['export']]);
        // $this->middleware(['permission:resend email participant'], ['only' => ['resendEmail']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(IndexTourParticipantRequest $request, string $uuid)
    {
        $data = $request->validated();

        $participants = $this->participantService->searchParticipant($data['search'] ?? null, $uuid, ['tourParticipants', 'transaction'], 10, $data['booking_status'] ?? null, $data['ticket_tour_id'] ?? null, $data['start_date'] ?? null, $data['end_date'] ?? null);

        return $this->participantService->successPaginate(TourParticipantResource::collection($participants), 200);
    }

    /**
     * Display a listing of the resource.
     */
    public function updateStatus(UpdateTourParticipantRequest $request, string $uuid)
    {
        $result = $request->validated();

        $participants = $this->participantService->updateByUuid($uuid, $result);

        return $this->participantService->success(new TourParticipantResource($participants), 200);
    }
}
