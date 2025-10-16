<?php

namespace App\Services\Admin;

use App\Models\BusinessType;
use App\Traits\HasBasicCrud;
use App\Traits\HasBasicSearch;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Pagination\LengthAwarePaginator;

class BusinessTypeService
{
    use HasBasicCrud, HasHttpResponse, HasBasicSearch;

    protected $model;

    public function __construct(BusinessType $businessType)
    {
        $this->model = $businessType;
    }
}
