<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\Store\StoreTicketRequest;
use App\Services\Public\PublicEventTransactionService;
use App\Http\Requests\User\Store\StoreRedeemCodeRequest;
use App\Http\Resources\User\Detail\PricingDetailResource;
use App\Http\Resources\User\Store\StoreOrderGroupResource;
use App\Http\Resources\User\Detail\OrderGroupDetailResource;
use App\Http\Requests\User\Store\StoreEventTransactionRequest;
use App\Http\Requests\User\Update\UpdateParticipantDetailRequest;
use App\Http\Resources\User\Detail\ParticipantTransactionResource;
use App\Http\Resources\User\Detail\OrderGroupWaitingPaymentResource;

class PublicEventTransactionController extends Controller
{
    protected $publicEventTransactionService;

    public function __construct(PublicEventTransactionService $publicEventTransactionService)
    {
        $this->publicEventTransactionService = $publicEventTransactionService;
    }

    public function createTicket(StoreTicketRequest $request, string $slug)
    {
        $data = $request->validated();

        $participants = $this->publicEventTransactionService->createTicket($data, $slug);

        return $this->publicEventTransactionService->success(new StoreOrderGroupResource($participants), 201, 'Successfully');
    }

    public function updateParticipantDetails(UpdateParticipantDetailRequest $updateParticipantDetailRequest, string $slug, string $uuid)
    {
        $data = $updateParticipantDetailRequest->validated();

        $eventTransaction = $this->publicEventTransactionService->updateParticipantDetails($data, $slug, $uuid);

        return $this->publicEventTransactionService->success(new OrderGroupDetailResource($eventTransaction), 200, 'Participant Details Updated Successfully.');
    }

    public function showEventTransaction(string $slug, string $uuid)
    {
        $eventTransaction = $this->publicEventTransactionService->getEventTransactionByUuid($slug, $uuid);

        $this->publicEventTransactionService->handleResourceNotExist($eventTransaction);

        return $this->publicEventTransactionService->success(new PricingDetailResource($eventTransaction), 200);
    }

    public function getAllParticipant(string $slug)
    {
        $result = $this->publicEventTransactionService->getAllParticipant($slug);

        return $this->publicEventTransactionService->success(new ParticipantTransactionResource($result['event_transaction']), 200);
    }

    public function redeemVoucher(StoreRedeemCodeRequest $storeRedeemCodeRequest, $slug, string $eventTransactionUuid)
    {
        $voucherCode = $storeRedeemCodeRequest->input('voucher_code');

        $this->publicEventTransactionService->redeemVoucher($eventTransactionUuid, $voucherCode, $slug);

        return $this->publicEventTransactionService->success('', 200, 'Voucher Redeemed Successfully');
    }

    public function deleteVoucherCode(string $slug, string $eventTransactionUuid)
    {
        $this->publicEventTransactionService->removeVoucher($eventTransactionUuid, $slug);

        return $this->publicEventTransactionService->success('', 200, 'Voucher Deleted Successfully');
    }

    public function eventGroupTransaction(StoreEventTransactionRequest $request, string $slug, string $uuid)
    {
        $data = $request->validated();

        $result = $this->publicEventTransactionService->eventGroupTransaction($slug, $uuid, $data);

        return $this->publicEventTransactionService->success($result, 201);
    }

    public function waitingPayment(string $slug, string $uuid)
    {
        if (request()->header('Accept') === 'text/event-stream') {
            return $this->publicEventTransactionService->waitingPaymentWithSSE($slug, $uuid);
        }

        $eventTransaction = $this->publicEventTransactionService->statusTransaction($slug, $uuid);

        return $this->publicEventTransactionService->success(new OrderGroupWaitingPaymentResource($eventTransaction));
    }
}
