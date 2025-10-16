<?php

namespace App\Traits;

use Illuminate\Pagination\LengthAwarePaginator;

trait HasBasicSearch
{
    public function search(array $relation = [], int $perPage = 10, ?string $query = null, array $searchableColumns = []): LengthAwarePaginator
    {
        $queryBuilder = $this->model->with($relation);

        if (!empty($query) && !empty($searchableColumns)) {
            $queryBuilder->where(function ($q) use ($query, $searchableColumns) {
                foreach ($searchableColumns as $column) {
                    $q->orWhere($column, 'like', '%' . $query . '%');
                }
            });
        }

        return $queryBuilder->latest()->paginate($perPage);
    }

    public function searchWithAuthUserId(array $relation = [], int $perPage = 10, ?string $query = null, array $searchableColumns = []): LengthAwarePaginator
    {
        $user_id = auth()->user()->id;
        $queryBuilder = $this->model->with($relation)->where('user_id', $user_id);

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
