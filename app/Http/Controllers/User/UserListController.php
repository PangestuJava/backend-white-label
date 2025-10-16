<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\User\UserListService;

class UserListController extends Controller
{
    protected $userListService;

    public function __construct(UserListService $userListService)
    {
        $this->userListService = $userListService;
    }

    /**
     * List Class for a filter participants.
     */
    public function listClasses(string $uuid)
    {
        $classes = $this->userListService->getMyClasses($uuid);

        return $this->userListService->success($classes);
    }

    /**
     * List Session for a filter participants.
     */
    public function listSessions(string $uuid)
    {
        $classes = $this->userListService->getMySessions($uuid);

        return $this->userListService->success($classes);
    }
}
