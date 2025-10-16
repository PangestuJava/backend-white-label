<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\User\UserEventService;
use App\Http\Resources\User\Index\EventResource;
use App\Http\Requests\User\Update\UpdateEventRequest;
use App\Http\Resources\User\Detail\DetailEventResource;

class UserEventController extends Controller
{
    protected $userEventService;

    public function __construct(UserEventService $userEventService)
    {
        $this->userEventService = $userEventService;
        $this->middleware(['permission:get event user'], ['only' => ['get']]);
        $this->middleware(['permission:index event user'], ['only' => ['index']]);
        $this->middleware(['permission:update event user'], ['only' => ['update']]);
        $this->middleware(['permission:delete event user'], ['only' => ['destroy']]);
        $this->middleware(['permission:update event status user'], ['only' => ['updateStatus']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->input('search', '');

        $events = $this->userEventService->getEvent(['brand'], 10, $query, ['name', 'slug']);

        return $this->userEventService->successPaginate(EventResource::collection($events), 200);
    }

    /**
     * Display the specified resource.
     */
    public function get(string $uuid)
    {
        $event = $this->userEventService->findByUuid($uuid);

        $this->userEventService->handleResourceNotExist($event);

        return $this->userEventService->success(new DetailEventResource($event), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEventRequest $updateEventRequest, string $uuid)
    {
        $this->userEventService->findByUuid($uuid);

        $data = $updateEventRequest->validated();

        $event = $this->userEventService->updateEventByUuid($uuid, $data);

        return $this->userEventService->success(new EventResource($event), 200, 'Event Updated Successfully');
    }

    /**
     * Update Status the specified resource in storage.
     */
    public function updateStatus(string $uuid)
    {
        $result = $this->userEventService->findByUuid($uuid);

        $this->userEventService->handleResourceNotExist($result);

        $event = $this->userEventService->updateEventStatus($uuid);

        return $this->userEventService->success($event, 200, 'Event Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $uuid)
    {
        $result = $this->userEventService->findByUuid($uuid);

        $this->userEventService->handleResourceNotExist($result);

        $this->userEventService->destroyWithFileMultipleUuid($uuid, 'event_id', 'image');

        return $this->userEventService->success('', 200, 'Event Deleted Successfully');
    }
}
