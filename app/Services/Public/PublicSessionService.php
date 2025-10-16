<?php

namespace App\Services\Public;

use Carbon\Carbon;
use App\Models\Event;
use App\Traits\HasBasicCrud;
use Illuminate\Support\Facades\DB;
use App\Traits\Http\HasHttpResponse;

/**
 * Class PublicSessionService.
 */
class PublicSessionService
{
    use HasHttpResponse, HasBasicCrud;

    protected $model;

    public function __construct(Event $event)
    {
        $this->model = $event;
    }

    public function eventDateSlug(string $slug)
    {
        // Ambil class berdasarkan ID
        $event = $this->model->where('slug', $slug)->first();

        $this->handleResourceNotExist($event);

        // Ambil semua sesi yang terkait dengan kelas ini
        $sessions = $event->sessions;

        // Mengambil tanggal unik dari sesi-sesi tersebut
        $dates = $sessions->pluck('date')->unique()->sort()->values()->map(function ($date, $index) {
            $carbonDate = Carbon::parse($date);
            return [
                'value' => $carbonDate->format('Y-m-d'),
                'label' => $carbonDate->format('Y-m-d'),
            ];
        })->values();

        return $dates;
    }

    public function getDateSession(string $slug, $date)
    {
        $event = $this->model->where('slug', $slug)->first();

        $this->handleResourceNotExist($event);

        $sessionPromotionView = DB::table('session_promotions_view')
            ->where('event_id', $event->id)
            ->where('is_active', true)
            ->whereDate('date', $date) // Menambahkan filter tanggal
            ->orderBy('order', 'asc')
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
}
