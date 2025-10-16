<?php

namespace App\Services\Admin;

use App\Models\LimitTransaction;
use App\Traits\HasBasicCrud;
use App\Traits\HasBasicSearch;
use App\Traits\Http\HasHttpResponse;

/**
 * Class LimitTransactionService.
 */
class LimitTransactionService
{
    use HasBasicCrud, HasHttpResponse;

    protected $model;

    public function __construct(LimitTransaction $limitTransaction)
    {
        $this->model = $limitTransaction;
    }
}
