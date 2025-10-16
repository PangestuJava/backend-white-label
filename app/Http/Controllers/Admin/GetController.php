<?php

namespace App\Http\Controllers\Admin;

use App\Services\Admin\GetService;
use App\Http\Controllers\Controller;

class GetController extends Controller
{
    protected $getService;

    public function __construct(GetService $getService)
    {
        $this->getService = $getService;
    }

    public function getFee(int $id)
    {
        $sessions = $this->getService->getFees($id);

        return $this->getService->success($sessions);
    }

    public function getDate(string $uuid)
    {
        $events = $this->getService->eventDate($uuid);

        return $this->getService->success($events);
    }

    public function getTicket(int $id, string $date)
    {
        $classes = $this->getService->getTicket($id, ['classes.sessions'], $date);

        return $this->getService->success($classes);
    }

    public function getDateUuid(string $eventUuid)
    {
        $events = $this->getService->eventDateUuid($eventUuid);

        return $this->getService->success($events, 200, 'Successfully');
    }

    public function getDateSession(string $eventUuid, $date)
    {
        $session = $this->getService->getDateSession($eventUuid, $date);

        return $this->getService->success($session, 200, 'Successfully');
    }
}
