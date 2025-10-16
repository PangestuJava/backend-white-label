<?php

namespace App\Services\Admin;

use App\Models\Event;
use App\Models\Classes;
use App\Traits\HasBasicCrud;
use App\Traits\HasBasicSearch;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class ClassesService.
 */
class ClassesService
{
    use HasBasicCrud, HasHttpResponse, HasBasicSearch;

    protected $model;

    protected $event;

    public function __construct(Classes $classes, Event $event)
    {
        $this->model = $classes;

        $this->event = $event;
    }

    public function createWithEvent(array $data, string $uuid)
    {
        $event = $this->event->where('uuid', $uuid)->first();

        $this->handleResourceNotExist($event);

        $data['event_id'] = $event->id;

        return $this->model->create($data);
    }

    public function searchClass(array $relation = [], int $perPage = 10, ?string $query = null, array $searchableColumns = [], string $uuid): LengthAwarePaginator
    {
        $event = $this->event->where('uuid', $uuid)->first();

        $this->handleResourceNotExist($event);

        $queryBuilder = $event->classes()->with($relation);

        if (!empty($query) && !empty($searchableColumns)) {
            $queryBuilder->where(function ($q) use ($query, $searchableColumns) {
                foreach ($searchableColumns as $column) {
                    $q->orWhere($column, 'like', '%' . $query . '%');
                }
            });
        }

        return $queryBuilder->orderBy('order')->paginate($perPage);
    }

    public function updateOrder(array $data, string $uuid)
    {
        $event = $this->event->where('uuid', $uuid)->first();
        $this->handleResourceNotExist($event);

        foreach ($data['classes'] as $classData) {
            $class = $this->model->where('id', $classData['id'])
                ->where('event_id', $event->id)
                ->first();
            $this->handleResourceNotExist($class, 'Class not found in this event.');

            $class->order = $classData['order'];
            $class->save();
        }

        return $data;
    }
}
