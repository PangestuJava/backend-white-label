<?php

namespace App\Services\Admin;

use App\Models\Country;
use App\Traits\HasBasicCrud;
use App\Traits\HasBasicSearch;
use App\Traits\Http\HasHttpResponse;

/**
 * Class CountryService.
 */
class CountryService
{
    use HasHttpResponse, HasBasicCrud, HasBasicSearch;

    protected $model;

    public function __construct(Country $country)
    {
        $this->model = $country;
    }
}
