<?php

namespace App\Services\User;

use App\Models\Rating;
use App\Models\MediaRating;
use App\Traits\HasBasicCrud;
use App\Traits\HasFileUpload;
use App\Traits\Http\HasHttpResponse;



class UserRatingService
{
    use HasBasicCrud, HasHttpResponse, HasFileUpload;
    protected $model;
    public function __construct(Rating $rating, MediaRating $mediaRating)
    {
        $this->model = $rating;

        $this->setModel($rating, $mediaRating);
    }
}