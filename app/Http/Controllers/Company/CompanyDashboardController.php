<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Services\Company\CompanyDashboardService;
use App\Http\Resources\Company\Index\WithdrawResource;
use App\Http\Requests\Company\Store\StoreWithdrawRequest;
use App\Http\Resources\Company\Index\TotalWithdrawResource;

class CompanyDashboardController extends Controller
{
    protected $companyDashboardService;

    public function __construct(CompanyDashboardService $companyDashboardService)
    {
        $this->companyDashboardService = $companyDashboardService;
        $this->middleware(['permission:get dashboard company'], ['only' => ['totalWithdraw']]);
        $this->middleware(['permission:index dashboard company'], ['only' => ['index']]);
        $this->middleware(['permission:create dashboard company'], ['only' => ['create']]);
    }

    public function index()
    {
        $withdraw = $this->companyDashboardService->indexWithdraw();

        return $this->companyDashboardService->success(WithdrawResource::collection($withdraw));
    }

    public function totalWithdraw()
    {
        $transaction = $this->companyDashboardService->totalWithdraw();

        return $this->companyDashboardService->success(new TotalWithdrawResource($transaction));
    }

    public function create(StoreWithdrawRequest $request)
    {
        $data = $request->validated();

        $withdraw = $this->companyDashboardService->createWithdraw($data);

        return $this->companyDashboardService->success(new WithdrawResource($withdraw));
    }
}
