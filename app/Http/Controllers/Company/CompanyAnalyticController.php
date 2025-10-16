<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Services\Company\CompanyAnalyticService;
use App\Http\Resources\Company\Index\AnalyticResource;
use App\Http\Requests\Company\Index\IndexAnalyticRequest;

class CompanyAnalyticController extends Controller
{
    protected $analyticService;

    public function __construct(CompanyAnalyticService $analyticService)
    {
        $this->analyticService = $analyticService;
        $this->middleware(['permission:index analytic company'], ['only' => ['index']]);
    }

    public function index(IndexAnalyticRequest $indexAnalytic, string $uuid)
    {
        $data = $indexAnalytic->validated();

        $data = $this->analyticService->getAnalyticData($data, $uuid);

        return $this->analyticService->success(new AnalyticResource($data), 200, 'Successfully');
    }
}
