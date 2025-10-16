<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Admin\ReportRatingService;
use App\Http\Resources\Admin\Index\ReportRatingResource;

class ReportRatingController extends Controller
{
    protected $reportRatingService;
    public function __construct(ReportRatingService $reportRatingService)
    {
        $this->reportRatingService = $reportRatingService;
        $this->middleware(['permission:get report rating'], ['only' => ['get']]);
        $this->middleware(['permission:index report rating'], ['only' => ['index']]);
        $this->middleware(['permission:delete report rating'], ['only' => ['destroy']]);
    }

    public function index()
    {
        $reportRating = $this->reportRatingService->getAllPaginate();

        return $this->reportRatingService->successPaginate(ReportRatingResource::collection($reportRating), 200);
    }


    public function get(string $uuid)
    {
        $result = $this->reportRatingService->findByUuid($uuid);

        $this->reportRatingService->handleResourceNotExist($result);

        $reportRating = $this->reportRatingService->findByUuid($uuid);

        return $this->reportRatingService->success(new ReportRatingResource($reportRating), 200);
    }


    public function destroy(string $uuid)
    {
        $result = $this->reportRatingService->findByUuid($uuid);

        $this->reportRatingService->handleResourceNotExist($result);

        $reportRating = $this->reportRatingService->destroyByUuid($uuid);

        return $this->reportRatingService->success('', 200, 'Report Deleted Successfully');
    }
}
