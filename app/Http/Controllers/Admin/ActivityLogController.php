<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\ActivityLogService;
use App\Http\Requests\Admin\Index\ActivityLogRequest;
use App\Http\Resources\Admin\Index\ActivityLogResource;

class ActivityLogController extends Controller
{

    protected $activityLogService;

    public function __construct(ActivityLogService $activityLogService)
    {
        $this->activityLogService = $activityLogService;

        $this->middleware(['permission:index activity log'], ['only' => ['index']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(ActivityLogRequest $request)
    {
        $data = $request->validated();

        $activities = $this->activityLogService->getAllActivityLogs(['causer'], 10, $data['search'] ?? null);

        return $this->activityLogService->successPaginate(ActivityLogResource::collection($activities));
    }
}
