<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\Public\PublicSessionService;

class PublicSessionController extends Controller
{
    protected $publicSessionService;

    public function __construct(PublicSessionService $publicSessionService)
    {
        $this->publicSessionService = $publicSessionService;
    }

    /**
     * Even Date for a session by date.
     */
    public function getDateSlug(string $slug)
    {
        $events = $this->publicSessionService->eventDateSlug($slug);

        return $this->publicSessionService->success($events, 200, 'Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function getDateSession(string $slug, $date)
    {
        $session = $this->publicSessionService->getDateSession($slug, $date);

        return $this->publicSessionService->success($session, 200, 'Successfully');
    }
}
