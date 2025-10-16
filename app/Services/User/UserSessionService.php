<?php

namespace App\Services\User;

use Carbon\Carbon;
use App\Models\Event;
use App\Models\Classes;
use App\Models\Session;
use App\Traits\HasBasicCrud;
use App\Traits\HasBasicSearch;
use App\Models\SessionPromotion;
use Illuminate\Support\Facades\DB;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class UserSessionService.
 */
class UserSessionService
{
    use HasBasicCrud, HasHttpResponse, HasBasicSearch;

    protected $model;

    protected $event, $classes;

    public function __construct(Session $session, Event $event, Classes $classes)
    {
        $this->model = $session;

        $this->event = $event;

        $this->classes = $classes;
    }

    public function searchSessionByEvent(array $relation = [], int $perPage = 10, ?string $search = null, array $searchableColumns = [], string $uuid): LengthAwarePaginator
    {
        $event = Event::where('uuid', $uuid)->first();
        $this->handleResourceNotExist($event);

        $queryBuilder = Session::whereHas('classes.event', function ($q) use ($event) {
            $q->where('id', $event->id);
        });

        if (!empty($search) && !empty($searchableColumns)) {
            $queryBuilder->where(function ($q) use ($search, $searchableColumns) {
                foreach ($searchableColumns as $column) {
                    $q->orWhere($column, 'like', '%' . $search . '%');
                }
            });
        }

        if (!empty($relation)) {
            $queryBuilder->with($relation);
        }

        return $queryBuilder->orderBy('order')->paginate($perPage);
    }

    public function createSession(array $data, string $uuid)
    {
        $result = $this->event->where('uuid', $uuid)->first();

        $this->handleResourceNotExist($result);

        $this->handleErrorCondition($result->sessions()->exists(), 'This event already has a session.');

        $data['event_id'] = $result->id;

        try {
            $session = $this->model->create($data);

            $session->updateQuota(0, 'Quota Created');

            return $session;
        } catch (\Throwable $e) {
            // Throw a user-friendly exception or handle it gracefully
            throw new \Exception('An error occurred while updating the session. Please try again.');
        }
    }

    public function updateSession($id, array $data)
    {
        try {
            $session = $this->model->find($id);

            $this->handleResourceNotExist($session);

            $currentQuota = $session->quotaHistories()->orderBy('created_at', 'desc')
                ->orderBy('id', 'desc') // Urutkan juga berdasarkan ID untuk memastikan
                ->first()->remaining_quota;

            $quotaChange = $data['quota'] - $currentQuota;

            if ($currentQuota !== $data['quota']) {
                $data['quota'] = $session->quota + $quotaChange;
            } else {
                $data['quota'] = $session->quota;
            }

            $session->update($data);

            if ($quotaChange !== 0) {
                $session->updateQuota($quotaChange, 'Quota Update');
            }

            // Recalculate after_promo for all related event promotions if price is updated
            if (isset($data['price'])) {
                $session->sessionPromotion()->each(function ($eventPromotion) use ($data) {
                    $eventPromotion->recalculateAfterPromo($data['price']);
                });
            }

            return $session;
        } catch (\Throwable $e) {
            // Throw a user-friendly exception or handle it gracefully
            throw new \Exception('An error occurred while updating the session. Please try again.');
        }
    }

    public function updateSessionStatus(string $id)
    {
        $session = $this->findById($id);

        $this->handleResourceNotExist($session);

        $session->is_active = !$session->is_active;

        $session->save();
    }

    public function createOrUpdateEventPromotion(array $data, int $id)
    {
        $session = $this->model->find($id);

        $this->handleResourceNotExist($session);

        // Assuming 'value' is the discount amount or percentage
        $discount = $data['value'];
        $price = $session->price;

        if ($data['type'] === 'percent') {
            $afterPromo = $price - ($price * ($discount / 100));
        } else {
            $afterPromo = $price - $discount;
        }

        // Check if afterPromo is negative
        if ($afterPromo < 0) {
            return response()->json([
                'message' => 'The after_promo value cannot be negative. Change value',
                'errors' => [
                    'after_promo' => 'The after_promo value cannot be negative. Change value'
                ]
            ], 422);
        }

        $sessionPromotion = SessionPromotion::withTrashed()->firstOrNew(
            ['session_id' => $id],
            [
                'type' => $data['type'],
                'value' => $data['value'],
                'after_promo' => $afterPromo,
                'quota' => $data['quota'],
                'date' => $data['date'],
                'due_date' => $data['due_date'],
            ]
        );

        // Jika entri ditemukan dan terhapus, hapus `deleted_at` (restore)
        if ($sessionPromotion->trashed()) {
            $sessionPromotion->restore();
        }

        // Update atau simpan data
        $sessionPromotion->fill([
            'type' => $data['type'],
            'value' => $data['value'],
            'after_promo' => $afterPromo,
            'quota' => $data['quota'],
            'date' => $data['date'],
            'due_date' => $data['due_date'],
        ]);

        $sessionPromotion->save();

        return $sessionPromotion;
    }

    public function duplicate($id)
    {
        // Temukan sesi berdasarkan ID
        $session = $this->model->find($id);

        $this->handleResourceNotExist($session);

        // Gandakan sesi dengan menambahkan "copy" pada nama
        $newSession = $session->replicate();
        $newSession->name .= ' copy';
        $newSession->save();

        $newSession->updateQuota(0, 'Quota Created from Company');

        return $newSession;
    }

    public function destroySession(int $id)
    {
        try {
            $session = $this->model->where('id', $id)->first();

            $this->handleResourceNotExist($session);

            if ($session->participants()->exists()) {
                return $this->success('', 400, 'Session cannot be deleted because it has related participants.');
            }

            $session->delete();

            return $this->success('', 200, 'Session Deleted Successfully');
        } catch (\Exception $e) {
            return $this->success('', 500, 'Failed to delete session. Error: ' . $e->getMessage());
        }
    }

    // Menghapus entitas berdasarkan ID
    public function destroyPromotion(int $id)
    {
        $promotion = SessionPromotion::find($id);

        $this->handleResourceNotExist($promotion);

        return $promotion->delete();
    }

    public function getMySession(string $uuid, array $relations = [])
    {
        $event = $this->event->where('uuid', $uuid)->first();

        $this->handleResourceNotExist($event);

        $classes = $this->classes->where('event_id', $event->id)->get();

        $sessions = collect();

        foreach ($classes as $class) {
            $classSessions = $this->model->where('classes_id', $class->id)->get();
            $sessions = $sessions->merge($classSessions);
        }

        return $sessions->map(function ($session) {
            return [
                'value' => $session->id,
                'label' => $session->name,
            ];
        });
    }

    public function getDateSession(string $slug, $date)
    {
        $event = $this->event->where('slug', $slug)->first();

        $this->handleResourceNotExist($event);

        $sessionPromotionView = DB::table('session_promotions_view')
            ->where('event_id', $event->id)
            ->where('is_active', true)
            ->whereDate('date', $date) // Menambahkan filter tanggal
            ->orderBy('created_at', 'asc')
            ->get();

        return $sessionPromotionView->map(function ($session) {
            return [
                'value' => $session->session_id,
                'label' => $session->name,
                'description' => $session->description,
                'quota' => $session->quota,
                'price' => intval($session->price),
                'type_promo' => $session->promotion_type,
                'value_promo' => $session->promotion_value != null ? intval($session->promotion_value) : null,
                'price_promo' => $session->promotion_after_promo != null ? intval($session->promotion_after_promo) : null,
                'quota_promo' => $session->promotion_quota,
                'time' => Carbon::parse($session->time)->format('H:i'),
                'due_time' => Carbon::parse($session->due_time)->format('H:i'),
                'date' => $session->date,
            ];
        });
    }

    public function updateOrder(array $data, string $uuid)
    {
        $event = $this->event->where('uuid', $uuid)->first();
        $this->handleResourceNotExist($event);

        foreach ($data['sessions'] as $sessionData) {
            $session = $this->model->where('id', $sessionData['id'])
                ->where('event_id', $event->id)
                ->first();
            $this->handleResourceNotExist($session, 'Session not found in this event.');

            $session->order = $sessionData['order'];
            $session->save();
        }

        return $data;
    }
}
