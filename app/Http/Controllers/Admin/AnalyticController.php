<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\AnalyticService;
use App\Http\Resources\Admin\Index\AnalyticResource;
use App\Http\Requests\Admin\Index\IndexAnalyticRequest;

class AnalyticController extends Controller
{
    protected $analyticService;

    public function __construct(AnalyticService $analyticService)
    {
        $this->analyticService = $analyticService;
        $this->middleware(['permission:index analytic'], ['only' => ['index']]);
    }

    public function index(IndexAnalyticRequest $indexAnalytic, string $uuid)
    {
        $data = $indexAnalytic->validated();

        $data = $this->analyticService->getAnalyticData($data, $uuid);

        return $this->analyticService->success(new AnalyticResource($data), 200, 'Successfully');
    }
}
