<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Admin\EventService;
use App\Http\Resources\Admin\Index\EventResource;
use App\Http\Requests\Admin\Store\StoreEventRequest;
use App\Http\Requests\Admin\Update\UpdateEventRequest;

class EventController extends Controller
{
    protected $eventService;

    public function __construct(EventService $eventService)
    {
        $this->eventService = $eventService;
        $this->middleware(['permission:get event'], ['only' => ['get']]);
        $this->middleware(['permission:index event'], ['only' => ['index']]);
        $this->middleware(['permission:create event'], ['only' => ['store']]);
        $this->middleware(['permission:update event'], ['only' => ['update']]);
        $this->middleware(['permission:delete event'], ['only' => ['destroy']]);
        $this->middleware(['permission:update event status'], ['only' => ['updateStatus']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->input('search', '');

        $is_internal = $request->input('is_internal', null);

        $events = $this->eventService->getEvent(['brand'], 10, $query, ['name', 'slug'], $is_internal);

        return $this->eventService->successPaginate(EventResource::collection($events), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEventRequest $storeEventRequest)
    {
        $data = $storeEventRequest->validated();

        $event = $this->eventService->createEvent($data);

        return $this->eventService->success(new EventResource($event), 201, 'Event Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function get(string $uuid)
    {
        $event = $this->eventService->findByUuid($uuid);

        $this->eventService->handleResourceNotExist($event);

        return $this->eventService->success(new EventResource($event), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEventRequest $updateEventRequest, string $uuid)
    {
        $result = $this->eventService->findByUuid($uuid);

        $this->eventService->handleResourceNotExist($result);

        $data = $updateEventRequest->validated();

        $event = $this->eventService->updateEventByUuid($uuid, $data);

        return $this->eventService->success(new EventResource($event), 200, 'Event Updated Successfully');
    }

    /**
     * Update Status the specified resource in storage.
     */
    public function updateStatus(string $uuid)
    {
        $result = $this->eventService->findByUuid($uuid);

        $this->eventService->handleResourceNotExist($result);

        $event = $this->eventService->updateEventStatus($uuid);

        return $this->eventService->success($event, 200, 'Event Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $uuid)
    {
        $result = $this->eventService->findByUuid($uuid);

        $this->eventService->handleResourceNotExist($result);

        $unit = $this->eventService->destroyWithFileMultipleUuid($uuid, 'event_id', 'image');

        return $this->eventService->success('', 200, 'Event Deleted Successfully');
    }
}
