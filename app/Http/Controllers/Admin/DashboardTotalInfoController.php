<?php

namespace App\Http\Controllers\Admin;

use App\Services\Admin\DashboardTotalInfoService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Index\TotalBusinessTypeRequest;
use App\Http\Requests\Admin\Index\TotalProfessionRequest;

class DashboardTotalInfoController extends Controller
{
    protected $dashboardTotalInfoService;

    public function __construct(DashboardTotalInfoService $dashboardTotalInfoService)
    {
        $this->dashboardTotalInfoService = $dashboardTotalInfoService;
        $this->middleware(['permission:get dashboard total info top'], ['only' => ['getTotalInfoTop']]);
        $this->middleware(['permission:get dashboard total info profession'], ['only' => ['getTotalProfession']]);
        $this->middleware(['permission:get dashboard total info business type'], ['only' => ['getTotalBusinessType']]);
    }

    public function getTotalInfoTop()
    {
        $totalInfo = $this->dashboardTotalInfoService->getTotalInfo();

        return $this->dashboardTotalInfoService->success($data = $totalInfo);
    }

    public function getTotalProfession(TotalProfessionRequest $totalProfessionRequest)
    {
        $data = $totalProfessionRequest->validated();

        $totalProfession = $this->dashboardTotalInfoService->getTotalProfession($data['order']);

        return $this->dashboardTotalInfoService->success($data = $totalProfession);
    }

    public function getTotalBusinessType(TotalBusinessTypeRequest $totalBusinessTypeRequest)
    {
        $data = $totalBusinessTypeRequest->validated();

        $totalProfession = $this->dashboardTotalInfoService->getTotalBusinessType($data['order']);

        return $this->dashboardTotalInfoService->success($data = $totalProfession);
    }
}
