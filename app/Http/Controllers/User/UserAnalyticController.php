<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\User\UserAnalyticService;
use App\Http\Resources\User\Index\AnalyticResource;
use App\Http\Requests\User\Index\IndexAnalyticRequest;

class UserAnalyticController extends Controller
{
    protected $analyticService;

    public function __construct(UserAnalyticService $analyticService)
    {
        $this->analyticService = $analyticService;
        $this->middleware(['permission:index analytic user'], ['only' => ['index']]);
    }

    public function index(IndexAnalyticRequest $indexAnalytic, string $uuid)
    {
        $data = $indexAnalytic->validated();

        $data = $this->analyticService->getAnalyticData($data, $uuid);

        return $this->analyticService->success(new AnalyticResource($data), 200, 'Successfully');
    }
}
