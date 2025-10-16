<?php

namespace App\Services\Public;

use Carbon\Carbon;
use App\Models\Event;
use App\Models\Classes;
use App\Models\EventVisit;
use App\Models\MediaEvent;
use App\Traits\HasBasicCrud;
use App\Traits\HasFileUpload;
use App\Traits\Http\HasHttpResponse;

/**
 * Class PublicEventService.
 */
class PublicEventService
{
    use HasHttpResponse, HasBasicCrud, HasFileUpload;

    protected $model;

    protected $relationModel;

    protected $eventVisit;

    public function __construct(Event $event, MediaEvent $mediaEvent, EventVisit $eventVisit)
    {
        $this->model = $event;

        $this->relationModel = $mediaEvent;

        $this->setModel($event, $mediaEvent);

        $this->eventVisit = $eventVisit;
    }

    public function getEvent(array $relations, int $paginate, array $filters)
    {
        $query = Event::query()
            ->where('is_active', true)
            ->with($relations);

        $today = Carbon::today();
        $now = Carbon::now();

        $this->applyDateRangeFilter($query, $filters['sort_by'] ?? '', $filters);

        if (!empty($filters['country'])) {
            $query->where('country', $filters['country']);
        }

        if (isset($filters['is_passed_event'])) {
            if ($filters['is_passed_event'] == '1' || $filters['is_passed_event'] === true) {
                $query->where(function ($q) use ($now) {
                    $q->whereRaw("CONCAT(due_date, ' ', COALESCE(due_time, '23:59:59')) < ?", [$now]);
                });
            } elseif ($filters['is_passed_event'] == '0' || $filters['is_passed_event'] === false) {
                $query->where(function ($q) use ($now) {
                    $q->whereRaw("CONCAT(due_date, ' ', COALESCE(due_time, '23:59:59')) >= ?", [$now]);
                });
            }
        }

        if (!empty($filters['search'])) {
            $this->applySearchFilter($query, $filters['search']);
        }

        $query->orderByRaw("
            CASE
                WHEN date <= ? AND due_date >= ? THEN 1
                WHEN date > ? THEN 2
                ELSE 3
            END, date ASC", [$today, $today, $today]);

        if (!empty($filters['page'])) {
            return $query->paginate($paginate);
        }

        return $query->get();
    }

    public function getCountries(array $filters = [])
    {
        $query = $this->model->select('country')
            ->distinct()
            ->where('is_active', true)
            ->whereDate('due_date', '>', now())
            ->orderBy('country');

        return $query->pluck('country');
    }

    public function getEventsTwoMonthsBeforeDueDate(array $relations)
    {
        $today = Carbon::today();
        $twoMonthsAgo = $today->copy()->addMonths(2);

        $query = Event::where('is_active', true)
            ->whereBetween('due_date', [$today, $twoMonthsAgo])
            ->with($relations)
            ->orderBy('due_date', 'asc');

        return $query->get();
    }

    public function getSlug(string $slug, array $relations = [])
    {
        $result = $this->model->where('slug', $slug)
            ->where('is_active', true)
            ->with($relations)->first();

        $this->handleResourceNotExist($result);

        return $result;
    }

    public function eventVisit(int $eventId)
    {
        return $this->eventVisit->create(['event_id' => $eventId]);
    }

    protected function applyDateRangeFilter($query, $sortBy, $filters = [])
    {
        if (isset($filters['is_passed_event'])) {
            return;
        }

        switch ($sortBy) {
            case 'month':
                $endRange = Carbon::today()->copy()->addMonth();
                break;
            case 'year':
                $endRange = Carbon::today()->copy()->addYear();
                break;
            case 'all':
            case '':
                $endRange = null; // No end range
                break;
            case 'week':
            default:
                $endRange = Carbon::today()->copy()->addWeek();
                break;
        }

        if ($endRange) {
            $query->where(function ($query) use ($endRange) {
                $query->whereBetween('date', [Carbon::today(), $endRange])
                    ->orWhereBetween('due_date', [Carbon::today(), $endRange]);
            });
        }
    }

    protected function applySearchFilter($query, ?string $search = null)
    {
        $query->where(function ($query) use ($search) {
            $query->where('city', 'like', '%' . $search . '%')
                ->orWhere('name', 'like', '%' . $search . '%')
                ->orWhere('slug', 'like', '%' . $search . '%')
                ->orWhere('country', 'like', '%' . $search . '%');
        });
    }
}
