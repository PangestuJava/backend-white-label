<?php

namespace App\Services\Admin;

use App\Models\Rating;
use App\Traits\HasBasicCrud;
use App\Traits\Http\HasHttpResponse;

class RatingService
{
    use HasBasicCrud, HasHttpResponse;

    protected $model;

    public function __construct(Rating $rating)
    {
        $this->model = $rating;
    }
}
