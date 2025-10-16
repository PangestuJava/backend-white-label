<?php

namespace App\Services\Admin;

use App\Traits\HasBasicCrud;
use App\Traits\HasFileUpload;
use App\Models\CityDestination;
use App\Traits\HasBasicSearch;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class CityDestinationService.
 */
class CityDestinationService
{
    use HasBasicCrud, HasHttpResponse, HasFileUpload, HasBasicSearch;

    protected $model;

    public function __construct(CityDestination $cityDestination)
    {
        $this->model = $cityDestination;
        $this->setModel($cityDestination);
    }
}
