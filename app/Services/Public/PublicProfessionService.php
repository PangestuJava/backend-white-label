<?php

namespace App\Services\Public;

use App\Models\Profession;
use App\Traits\HasBasicCrud;
use App\Traits\Http\HasHttpResponse;

/**
 * Class PublicProfessionService.
 */
class PublicProfessionService
{
    use HasBasicCrud, HasHttpResponse;

    protected $model;

    public function __construct(Profession $profession)
    {
        $this->model = $profession;
    }
}
