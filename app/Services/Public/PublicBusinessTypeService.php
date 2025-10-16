<?php

namespace App\Services\Public;

use App\Models\BusinessType;
use App\Traits\HasBasicCrud;
use App\Traits\Http\HasHttpResponse;

/**
 * Class PublicBusinessTypeService.
 */
class PublicBusinessTypeService
{
    use HasBasicCrud, HasHttpResponse;

    protected $model;

    public function __construct(BusinessType $businessType)
    {
        $this->model = $businessType;
    }
}
