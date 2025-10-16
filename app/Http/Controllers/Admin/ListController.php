<?php

namespace App\Http\Controllers\Admin;

use App\Services\Admin\ListService;
use App\Http\Controllers\Controller;

class ListController extends Controller
{
    protected $listService;

    public function __construct(ListService $listService)
    {
        $this->listService = $listService;
    }

    public function listTicketTour(string $uuid)
    {
        $sessions = $this->listService->getMyTicketTour($uuid);

        return $this->listService->success($sessions);
    }

    public function listBusinessType()
    {
        $sessions = $this->listService->getBusinessTypes();

        return $this->listService->success($sessions);
    }

    public function listTourParticipant(string $uuid)
    {
        $sessions = $this->listService->getTourParticipant($uuid);

        return $this->listService->success($sessions);
    }

    public function listFeeEvent()
    {
        $sessions = $this->listService->getFeeEvent();

        return $this->listService->success($sessions);
    }

    public function listProductCategory()
    {
        $sessions = $this->listService->getProductCategory();

        return $this->listService->success($sessions);
    }

    /**
     * List Session for a filter participants.
     */
    public function listSessions(string $uuid)
    {
        $classes = $this->listService->getMySessions($uuid);

        return $this->listService->success($classes);
    }

    public function listClass(string $uuid)
    {
        $classes = $this->listService->getMyClasses($uuid);

        return $this->listService->success($classes);
    }

    public function listDateId(int $id)
    {
        $events = $this->listService->eventDateId($id);

        return $this->listService->success($events);
    }
}
