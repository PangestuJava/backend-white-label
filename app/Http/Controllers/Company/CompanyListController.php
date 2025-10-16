<?php

namespace App\Http\Controllers\Company;

use App\Models\Event;
use App\Http\Controllers\Controller;
use App\Services\Company\CompanyListService;

class CompanyListController extends Controller
{
    protected $companyListService;

    public function __construct(CompanyListService $companyListService)
    {
        $this->companyListService = $companyListService;
    }

    /**
     * List Brand for a event.
     */
    public function listBrands()
    {
        $brands = $this->companyListService->getMyBrands();

        return $this->companyListService->success($brands);
    }

    /**
     * List Class for a filter participants.
     */
    public function listClasses(string $uuid)
    {
        $classes = $this->companyListService->getMyClasses($uuid);

        return $this->companyListService->success($classes);
    }

    /**
     * List Session for a filter participants.
     */
    public function listSessions(string $uuid)
    {
        $classes = $this->companyListService->getMySessions($uuid);

        return $this->companyListService->success($classes);
    }

    /**
     * List Session for a filter participants.
     */
    public function listWithdrawDate()
    {
        $withdraws = $this->companyListService->getMyWithdraw();

        return $this->companyListService->success($withdraws);
    }
}
