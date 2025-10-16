<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\Index\FeedBackResource;
use App\Services\Admin\FeedBackService;

class FeedBackController extends Controller
{
    protected $feedBackService;

    public function __construct(FeedBackService $feedBackService)
    {
        $this->feedBackService = $feedBackService;
        // $this->middleware(['permission:index feedback'], ['only' => ['index']]);
    }

    public function index()
    {
        $type = request()->query('type');
        $rate = request()->query('rate');

        $data = $this->feedBackService->getAllFeedBack($type, $rate);

        $countByRate = $this->feedBackService->getCountByRate($type, $rate);

        return $this->feedBackService->successPaginate(FeedBackResource::collection($data), 200, 'successfully', [
            'count_by_rate' => $countByRate,
        ]);
    }
}
