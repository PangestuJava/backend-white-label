<?php

namespace App\Services\Admin;

use App\Models\Unit;
use App\Models\MediaUnit;
use App\Traits\HasBasicCrud;
use App\Traits\HasBasicSearch;
use App\Traits\HasFileUpload;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class UnitService.
 */
class UnitService
{
    use HasFileUpload, HasBasicCrud, HasHttpResponse, HasBasicSearch;

    protected $model;

    public function __construct(Unit $unit, MediaUnit $mediaUnit)
    {
        $this->model = $unit;

        $this->setModel($unit, $mediaUnit);
    }
}
