<?php

namespace App\Services\Admin;

use App\Models\Fee;
use App\Traits\HasBasicCrud;
use App\Traits\HasBasicSearch;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Class FeeService.
 */
class FeeService
{
    use HasBasicCrud, HasHttpResponse, HasBasicSearch;

    protected $model;

    public function __construct(Fee $fee)
    {
        $this->model = $fee;
    }

    public function searchEvent(array $relation = [], int $perPage = 10, ?string $query = null, array $searchableColumns = []): LengthAwarePaginator
    {
        $queryBuilder = $this->model->where('type', 'event')->with($relation);

        if (!empty($query) && !empty($searchableColumns)) {
            $queryBuilder->where(function ($q) use ($query, $searchableColumns) {
                foreach ($searchableColumns as $column) {
                    $q->orWhere($column, 'like', '%' . $query . '%');
                }
            });
        }

        return $queryBuilder->latest()->paginate($perPage);
    }
}
