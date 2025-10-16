<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\Cache\Store;
use App\Services\Public\PublicTransactionFeedBackService;
use App\Http\Requests\Public\Store\StoreTransactionFeedBackRequest;

class PublicTransactionFeedBackController extends Controller
{
    protected $service;

    public function __construct(PublicTransactionFeedBackService $publicTransactionFeedBackService)
    {
        $this->service = $publicTransactionFeedBackService;
    }

    public function store(StoreTransactionFeedBackRequest $request)
    {
        $data = $request->validated();

        $result = $this->service->store($data);

        return $this->service->success($result);
    }
}
