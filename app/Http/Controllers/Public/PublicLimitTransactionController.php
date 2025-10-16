<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\Public\PublicLimitTransactionService;
use App\Http\Resources\Public\Index\PublicLimitTransactionResource;

class PublicLimitTransactionController extends Controller
{
    protected $PublicLimitTransactionService;

    public function __construct(PublicLimitTransactionService $PublicLimitTransactionService)
    {
        $this->PublicLimitTransactionService = $PublicLimitTransactionService;
    }

    public function get()
    {
        $limitTransaction = $this->PublicLimitTransactionService->getLimit();

        return $this->PublicLimitTransactionService->success(new PublicLimitTransactionResource($limitTransaction));
    }
}
