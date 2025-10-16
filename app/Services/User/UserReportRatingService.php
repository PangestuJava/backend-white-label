<?php

namespace App\Services\User;

use App\Models\ReportRating;
use App\Traits\HasBasicCrud;
use App\Traits\Http\HasHttpResponse;

class UserReportRatingService
{
    use HasBasicCrud, HasHttpResponse;
    protected $model;

    public function __construct(ReportRating $reportRating)
    {
        $this->model = $reportRating;
    }
}