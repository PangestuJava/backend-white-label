<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\User\Detail\QrDetailResource;
use App\Services\User\UserDetailOrderHistoryService;
use App\Http\Resources\User\Detail\DetailTourInvoiceResource;

class UserDetailOrderHistoryController extends Controller
{
    protected $tourDetailOrderHistoryService;

    public function __construct(UserDetailOrderHistoryService $tourDetailOrderHistoryService)
    {
        $this->tourDetailOrderHistoryService = $tourDetailOrderHistoryService;
    }

    /**
     * Display a get of the resource event.
     */
    public function getEvent(string $uuid)
    {
        $qr = $this->tourDetailOrderHistoryService->qrDetail($uuid, ['participants', 'event', 'participants.session', 'participants.classes']);

        return $this->tourDetailOrderHistoryService->success(new QrDetailResource($qr), 200);
    }

    /**
     * Display a get of the resource tour.
     */
    public function getTour(string $uuid)
    {
        $result = $this->tourDetailOrderHistoryService->getDetailPaymentInvoice($uuid);

        return $this->tourDetailOrderHistoryService->success(new DetailTourInvoiceResource($result), 200);
    }
}
