<?php

namespace App\Services\Company;

use Carbon\Carbon;
use App\Models\Event;
use App\Models\Classes;
use App\Traits\HasBasicCrud;
use App\Traits\HasBasicSearch;
use Illuminate\Support\Facades\DB;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class CompanyClassesService.
 */
class CompanyClassesService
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

        // $this->handleErrorCondition($event->classes()->exists(), 'This event already has a class.');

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

    public function getMyClasses(string $uuid, array $relations = [])
    {
        $event = $this->event->where('uuid', $uuid)->first();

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
        // Query dengan filter tanggal
        $classes = DB::table('session_promotions_view')
            ->where('class_id', $id)
            ->whereDate('date', $date) // Menambahkan filter tanggal
            ->orderBy('session_id', 'asc')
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
