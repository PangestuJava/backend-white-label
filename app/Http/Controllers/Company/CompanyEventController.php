<?php

namespace App\Http\Controllers\Company;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Company\CompanyEventService;
use App\Http\Resources\Company\Index\EventResource;
use App\Http\Requests\Company\Store\StoreEventRequest;
use App\Http\Requests\Company\Update\UpdateEventRequest;
use App\Http\Resources\Company\Detail\DetailEventResource;

class CompanyEventController extends Controller
{
    protected $companyeventService;

    public function __construct(CompanyEventService $companyeventService)
    {
        $this->companyeventService = $companyeventService;
        $this->middleware(['permission:get event company'], ['only' => ['get']]);
        $this->middleware(['permission:index event company'], ['only' => ['index']]);
        $this->middleware(['permission:create event company'], ['only' => ['store']]);
        $this->middleware(['permission:update event company'], ['only' => ['update']]);
        $this->middleware(['permission:delete event company'], ['only' => ['destroy']]);
        $this->middleware(['permission:update event status company'], ['only' => ['updateStatus']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->input('search', '');

        $events = $this->companyeventService->getEvent(['brand'], 10, $query, ['name', 'slug']);

        return $this->companyeventService->successPaginate(EventResource::collection($events), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEventRequest $storeEventRequest)
    {
        $data = $storeEventRequest->validated();

        $event = $this->companyeventService->createEvent($data);

        return $this->companyeventService->success(new EventResource($event), 201, 'Event Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function get(string $uuid)
    {
        $event = $this->companyeventService->findByUuidWithRelation($uuid, ['brand', 'company', 'mediaEvents']);

        return $this->companyeventService->success(new DetailEventResource($event), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEventRequest $updateEventRequest, string $uuid)
    {
        $data = $updateEventRequest->validated();

        $event = $this->companyeventService->updateEventByUuid($uuid, $data);

        return $this->companyeventService->success(new EventResource($event), 200, 'Event Updated Successfully');
    }

    /**
     * Update Status the specified resource in storage.
     */
    public function updateStatus(string $uuid)
    {
        $event = $this->companyeventService->updateEventStatus($uuid);

        return $this->companyeventService->success($event, 200, 'Event Update Status Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $uuid)
    {
        $this->companyeventService->destroyWithFileMultipleUuid($uuid, 'event_id', 'image');

        return $this->companyeventService->success('', 200, 'Event Deleted Successfully');
    }
}
