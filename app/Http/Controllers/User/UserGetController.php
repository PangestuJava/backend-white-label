<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\User\UserGetService;

class UserGetController extends Controller
{
    protected $userGetService;

    public function __construct(UserGetService $userGetService)
    {
        $this->userGetService = $userGetService;
    }

    /**
     * Even Date for a session by date.
     */
    public function getDate(string $uuid)
    {
        $events = $this->userGetService->eventDate($uuid);

        return $this->userGetService->success($events);
    }
}
