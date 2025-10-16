<?php

namespace App\Services\Public;

use App\Models\LimitTransaction;
use App\Traits\Http\HasHttpResponse;

/**
 * Class PublicLimitTransactionService.
 */
class PublicLimitTransactionService
{
    use HasHttpResponse;

    protected $model;

    public function __construct(LimitTransaction $limitTraLimitTransaction)
    {
        $this->model = $limitTraLimitTransaction;
    }

    public function getLimit()
    {
        $limit = $this->model->first();

        $this->handleResourceNotExist($limit);

        return $limit;
    }
}
