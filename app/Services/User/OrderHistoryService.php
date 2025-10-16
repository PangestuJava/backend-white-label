<?php

namespace App\Services\User;

use App\Traits\HasBasicCrud;
use App\Models\EventTransaction;
use App\Models\TourTransaction;
use App\Traits\Http\HasHttpResponse;

/**
 * Class OrderHistoryService.
 */
class OrderHistoryService
{
    use HasBasicCrud, HasHttpResponse;

    protected $model;

    protected $tour;

    public function __construct(EventTransaction $eventTransaction, TourTransaction $tourTransaction)
    {
        $this->model = $eventTransaction;

        $this->tour = $tourTransaction;
    }

    public function orderHistoryEvent(array $relations = [], ?string $search = null, ?string $status = null)
    {
        $query = $this->model->where('user_id', auth()->id())
            ->whereHas('transactions', function ($q) use ($status) {
                if (!empty($status)) {
                    $q->where('status', $status);
                }
            })
            ->with($relations);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('event', function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%');
                })
                    ->orWhereDate('created_at', $search);
            });
        }

        $query->with(['event' => function ($q) {
            $q->withTrashed();
        }]);

        $query->orderBy('created_at', 'desc');

        return $query->get();
    }

    public function orderDetailEvent(string $uuid, array $relations = [])
    {
        $data = $this->model
            ->where('user_id', auth()->id())
            ->where('uuid', $uuid)
            ->whereHas('transactions')
            ->with(array_merge($relations, ['event' => function ($query) {
                $query->withTrashed(); // Menyertakan event yang dihapus
            }]))->first();

        $this->handleResourceNotExist($data);

        return $data;
    }

    public function orderHistoryTour(array $relations = [], ?string $search = null, ?string $status = null)
    {
        $query = $this->tour->where('user_id', auth()->id())
            ->whereHas('transaction', function ($q) use ($status) {
                if (!empty($status)) {
                    $q->where('status', $status);
                }
            })
            ->with($relations);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('tour', function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%');
                })
                    ->orWhereDate('created_at', $search);
            });
        }

        $query->with(['tour' => function ($q) {
            $q->withTrashed();
        }]);

        $query->orderBy('created_at', 'desc');

        return $query->get();
    }

    public function orderDetailTour(string $uuid, array $relations = [])
    {
        $data = $this->tour
            ->where('user_id', auth()->id())
            ->where('uuid', $uuid)
            ->whereHas('transaction')
            ->with(array_merge($relations, ['tour' => function ($query) {
                $query->withTrashed(); // Menyertakan tour yang dihapus
            }]))->first();

        $this->handleResourceNotExist($data);

        return $data;
    }
}
