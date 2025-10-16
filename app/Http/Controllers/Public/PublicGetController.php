<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\Public\PublicGetService;
use App\Http\Resources\Public\Index\PaymentChannelResource;

class PublicGetController extends Controller
{
    protected $getService;

    public function __construct(PublicGetService $getService)
    {
        $this->getService = $getService;
    }

    public function paymentChannel()
    {
        $channels = $this->getService->paymentChannel();

        if ($channels->isEmpty()) {
            return $this->getService->error("No payment channels found", 404);
        }

        $formatted = PaymentChannelResource::collection($channels)->collection;

        return $this->getService->success($formatted->groupBy('payment_type'), 200);
    }
}
