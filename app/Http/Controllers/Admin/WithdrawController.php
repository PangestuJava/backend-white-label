<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Services\Admin\WithdrawService;
use Maatwebsite\Excel\Excel as Maatwebsite;
use App\Exports\ParticipantExportDetailHistoryCsv;
use App\Http\Resources\Admin\Index\WithdrawResource;
use App\Http\Requests\Admin\Update\UpdateWithdrawRequest;
use App\Http\Resources\Admin\Index\TotalWithdrawResource;
use App\Http\Requests\Admin\Store\StoreWithdrawFeeRequest;
use App\Http\Resources\Admin\Detail\DetailHistoryResource;
use App\Http\Resources\Admin\Detail\DetailWithdrawResource;
use App\Http\Resources\Admin\Detail\DetailWithdrawFeeResource;

class WithdrawController extends Controller
{
    protected $withdrawService;

    public function __construct(WithdrawService $withdrawService)
    {
        $this->withdrawService = $withdrawService;
        $this->middleware(['permission:get withdraw'], ['only' => ['get']]);
        $this->middleware(['permission:index withdraw'], ['only' => ['index']]);
        $this->middleware(['permission:update withdraw'], ['only' => ['update']]);
        $this->middleware(['permission:total withdraw'], ['only' => ['totalWithdraw']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function indexWithdraw(Request $request)
    {
        $query = $request->input('search', '');

        $companies = $this->withdrawService->indexWithdraw($query);

        return $this->withdrawService->successPaginate(WithdrawResource::collection($companies), 200);
    }

    /**
     * Display the specified resource.
     */
    public function totalWithdraw(string $uuid)
    {
        $transaction = $this->withdrawService->totalWithdraw($uuid);

        return $this->withdrawService->success(new TotalWithdrawResource($transaction));
    }

    /**
     * Display the specified resource.
     */
    public function getSaldo(Request $request, string $uuid)
    {
        $query = $request->input('search', '');

        $withdraw = $this->withdrawService->getSaldo($query, $uuid);

        return $this->withdrawService->success(DetailWithdrawResource::collection($withdraw), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateStatus(UpdateWithdrawRequest $request, string $uuid)
    {
        $data = $request->validated();

        $withdraw = $this->withdrawService->updateStatus($uuid, $data);

        return $this->withdrawService->success(new DetailWithdrawResource($withdraw), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function detailHistory(string $uuid)
    {
        $history = $this->withdrawService->detailHistory($uuid);

        $withdraw = $this->withdrawService->findByUuid($uuid);

        return $this->withdrawService->successPaginate(DetailHistoryResource::collection($history), 200, 'Successfully', ['company' => $withdraw->company->name, 'start_date' => $withdraw->start_date, 'end_date' => $withdraw->end_date]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function detailHistoryExport(string $uuid)
    {
        return Excel::download(new ParticipantExportDetailHistoryCsv($uuid, []), 'Participants.xlsx', Maatwebsite::XLSX);

        return $this->withdrawService->success('', 200, 'File has been created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function getFee(Request $request, string $uuid)
    {
        $query = $request->input('search', '');

        $withdraw = $this->withdrawService->getFee($query, $uuid);

        return $this->withdrawService->success(DetailWithdrawFeeResource::collection($withdraw), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function createFee(StoreWithdrawFeeRequest $request, string $uuid)
    {
        $data = $request->validated();

        $withdraw = $this->withdrawService->createFee($uuid, $data);

        return $this->withdrawService->success(new DetailWithdrawFeeResource($withdraw), 200);
    }
}
