<?php

namespace App\Services\Admin;

use App\Models\Profession;
use App\Traits\HasBasicCrud;
use App\Traits\HasBasicSearch;
use App\Traits\Http\HasHttpResponse;

class ProfessionService
{
    use HasBasicCrud, HasHttpResponse, HasBasicSearch;

    protected $model;

    public function __construct(Profession $profession)
    {
        $this->model = $profession;
    }
}
