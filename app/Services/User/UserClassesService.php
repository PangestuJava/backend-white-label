<?php

namespace App\Services\User;

use Carbon\Carbon;
use App\Models\Event;
use App\Models\Classes;
use App\Traits\HasBasicCrud;
use Illuminate\Support\Facades\DB;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class UserClassesService.
 */
class UserClassesService
{
    use HasHttpResponse, HasBasicCrud;

    protected $model;

    protected $events;

    public function __construct(Classes $classes, Event $event)
    {
        $this->model = $classes;

        $this->events = $event;
    }

    public function searchClass(array $relation = [], int $perPage = 10, ?string $query = null, array $searchableColumns = [], string $uuid): LengthAwarePaginator
    {
        $event = $this->events->where('uuid', $uuid)->first();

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

    public function createWithEvent(array $data, string $uuid)
    {
        $event = $this->events->where('uuid', $uuid)->first();

        $this->handleResourceNotExist($event);

        $this->handleErrorCondition($event->classes()->exists(), 'This event already has a class.');

        $data['event_id'] = $event->id;

        return $this->model->create($data);
    }

    public function findEventSlug(string $slug, array $relations = [])
    {
        return $this->events->where('slug', $slug)->with($relations)->first();
    }

    public function getMyClasses(string $slug, array $relations = [])
    {
        $event = $this->findEventSlug($slug, $relations);

        $classes = $this->model->where('event_id', $event->id)->get();

        return $classes->map(function ($class) {
            return [
                'value' => $class->id,
                'label' => $class->name,
            ];
        });
    }

    public function getTicket(int $id, array $relations = [], $date)
    {
        $formattedDate = Carbon::parse($date)->format('Y-m-d');

        // Query dengan filter tanggal
        $classes = DB::table('session_promotions_view')
            ->where('class_id', $id)
            ->whereDate('date', $date) // Menambahkan filter tanggal
            ->orderBy('created_at', 'asc')
            ->get();

        // Memetakan hasil query menjadi format yang diinginkan
        return $classes->map(function ($class) {
            return [
                'value' => $class->session_id,
                'label' => $class->name,
                'quota' => $class->quota,
                'price' => intval($class->price),
                'type_promo' => $class->promotion_type,
                'value_promo' => $class->promotion_value != null ? intval($class->promotion_value) : null,
                'price_promo' => $class->promotion_after_promo != null ? intval($class->promotion_after_promo) : null,
                'quota_promo' => $class->promotion_quota,
                'time' => Carbon::parse($class->time)->format('H:i'),
                'due_time' => Carbon::parse($class->due_time)->format('H:i'),
                'date' => $class->date,
            ];
        });
    }

    public function updateOrder(array $data, string $uuid)
    {
        $event = $this->events->where('uuid', $uuid)->first();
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
