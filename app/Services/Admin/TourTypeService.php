<?php

namespace App\Services\Admin;

use App\Models\TourType;
use App\Traits\HasBasicCrud;
use App\Traits\HasBasicSearch;
use App\Traits\Http\HasHttpResponse;

/**
 * Class TourTypeService.
 */
class TourTypeService
{
    use HasBasicCrud, HasHttpResponse, HasBasicSearch;

    protected $model;

    public function __construct(TourType $tourType)
    {
        $this->model = $tourType;
    }
}
