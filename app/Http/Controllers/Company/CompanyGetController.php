<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Services\Company\CompanyGetService;
use App\Http\Requests\Company\Index\IncomeWithdrawRequest;

class CompanyGetController extends Controller
{
    protected $companyGetService;

    public function __construct(CompanyGetService $companyGetService)
    {
        $this->companyGetService = $companyGetService;
    }

    /**
     * Even Date for a session by date.
     */
    public function getDate(string $uuid)
    {
        $events = $this->companyGetService->eventDate($uuid);

        return $this->companyGetService->success($events);
    }

    /**
     * Date range beetwen start date and end date event.
     */
    public function getDateUuid(string $eventUuid)
    {
        $events = $this->companyGetService->eventDateUuid($eventUuid);

        return $this->companyGetService->success($events, 200);
    }

    /**
     * Even Date for a session by date.
     */
    public function getDateSession(string $eventUuid, $date)
    {
        $session = $this->companyGetService->getDateSession($eventUuid, $date);

        return $this->companyGetService->success($session, 200);
    }

    /**
     * Even Date for a session by date.
     */
    public function getIncomeWithdraw(IncomeWithdrawRequest $request)
    {
        $data = $request->validated();

        $session = $this->companyGetService->getIncomeWithdraw($data);

        return $this->companyGetService->success($session, 200);
    }
}
