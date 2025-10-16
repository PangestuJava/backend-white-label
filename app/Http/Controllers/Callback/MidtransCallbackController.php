<?php

namespace App\Http\Controllers\Callback;

use App\Http\Controllers\Controller;
use App\Services\Callback\MidtransCallbackService;
use Illuminate\Http\Request;

class MidtransCallbackController extends Controller
{
    protected $midtransCallbackService;

    public function __construct(MidtransCallbackService $midtransCallbackService)
    {
        $this->midtransCallbackService = $midtransCallbackService;
    }

    /**
     * Handle payment gateway callback.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function callbackPaymentGateway(Request $request)
    {
        $result = $this->midtransCallbackService->callbackPaymentGateway($request);

        return $result;
    }
}
