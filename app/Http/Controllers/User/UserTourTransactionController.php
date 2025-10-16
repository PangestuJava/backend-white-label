<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\User\UserTourTransactionService;
use App\Http\Resources\User\Index\StoreTicketResource;
use App\Http\Requests\User\Store\StoreTourTicketRequest;
use App\Http\Resources\User\Detail\DetailTicketResource;
use App\Http\Requests\User\Update\UpdateTourTicketRequest;
use App\Http\Requests\User\Store\StoreRedeemCodeTourRequest;
use App\Http\Resources\User\Detail\DetailTourInvoiceResource;
use App\Http\Resources\User\Index\UserTourTransactionResource;
use App\Http\Resources\User\Detail\DetailTourParticipantResource;

class UserTourTransactionController extends Controller
{
    protected $tourTransactionService;

    public function __construct(UserTourTransactionService $tourTransactionService)
    {
        $this->tourTransactionService = $tourTransactionService;
    }

    public function storeTicket(StoreTourTicketRequest $request, string $slug)
    {
        $data = $request->validated();

        $storeTicket = $this->tourTransactionService->storeTicket($data, $slug);

        return $this->tourTransactionService->success(new StoreTicketResource($storeTicket), 200);
    }

    public function updateDetailTourParticipant(UpdateTourTicketRequest $request, string $slug, string $uuid)
    {
        $data = $request->validated();

        $storeTicket = $this->tourTransactionService->detailTourParticipant($data, $slug, $uuid);

        $this->tourTransactionService->checkQuota($slug, $uuid);

        return $this->tourTransactionService->success(DetailTicketResource::collection($storeTicket->tourParticipants), 200);
    }

    public function getDetailTourParticipant(string $slug, string $uuid)
    {
        $storeTicket = $this->tourTransactionService->getTourParticipant($slug, $uuid);

        return $this->tourTransactionService->success(new DetailTourParticipantResource($storeTicket), 200);
    }

    public function storeVoucher(StoreRedeemCodeTourRequest $request, string $slug, string $uuid)
    {
        $data = $request->validated();

        $tourTransaction = $this->tourTransactionService->redeemVoucher($uuid, $data['voucher_code'], $slug);

        return $this->tourTransactionService->success($tourTransaction, 200, 'Voucher Redeemed Successfully');
    }

    public function deleteVoucher(string $slug, string $tourTransactionUuid)
    {
        $tourTransaction = $this->tourTransactionService->deleteVoucherCode($tourTransactionUuid, $slug);

        return $this->tourTransactionService->success($tourTransaction, 200, 'Voucher Deleted Successfully');
    }

    public function paymentTicket(string $slug, string $uuid)
    {
        $result = $this->tourTransactionService->tourTransaction($slug, $uuid);

        return $this->tourTransactionService->success($result);
    }

    public function getDetailTourTransaction(string $slug, string $uuid)
    {
        $result = $this->tourTransactionService->detailTourTransaction($slug, $uuid);

        if ($result['tour_transaction'] === null) {
            return $this->tourTransactionService->error($result['message']);
        }

        return $this->tourTransactionService->success(new UserTourTransactionResource($result['tour_transaction']), 200);
    }

    public function getDetailTourTransactionSuccess(string $slug, string $uuid)
    {
        $result = $this->tourTransactionService->detailTourTransactionSuccess($slug, $uuid);

        if ($result['tour_transaction'] === null) {
            return $this->tourTransactionService->error($result['message']);
        }

        return $this->tourTransactionService->success(new UserTourTransactionResource($result['tour_transaction']), 200);
    }

    public function getDetailPaymentInvoice(string $slug, string $uuid)
    {
        $result = $this->tourTransactionService->getDetailPaymentInvoice($slug, $uuid);

        return $this->tourTransactionService->success(new DetailTourInvoiceResource($result), 200);
    }
}
