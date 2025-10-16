<?php

namespace App\Services\Admin;

use App\Models\ReportRating;
use App\Traits\HasBasicCrud;
use App\Traits\Http\HasHttpResponse;

class ReportRatingService
{
    use HasBasicCrud, HasHttpResponse;

    protected $model;

    public function __construct(ReportRating $reportRating)
    {
        $this->model = $reportRating;
    }
}
