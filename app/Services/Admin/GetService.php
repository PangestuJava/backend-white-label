<?php

namespace App\Services\Admin;

use Carbon\Carbon;
use App\Models\Fee;
use App\Models\Event;
use App\Models\Classes;
use App\Models\BusinessType;
use App\Traits\HasBasicCrud;
use Illuminate\Support\Facades\DB;
use App\Traits\Http\HasHttpResponse;

/**
 * Class GetService.
 */
class GetService
{
    use HasBasicCrud, HasHttpResponse;

    protected $model;

    protected $businessType;

    protected $event;

    public function __construct(Fee $fee, BusinessType $businessType, Event $event)
    {
        $this->model = $fee;

        $this->businessType = $businessType;

        $this->event = $event;
    }

    // harus diganti kalau udah ada fee tour
    public function getFees(int $id)
    {
        $businessType = $this->businessType->where('id', $id)->first();

        $this->handleResourceNotExist($businessType);

        // Periksa apakah businessType adalah "Event Organizer"
        if ($businessType->name !== 'Event Organizer') {
            return [
                'value' => null,
                'label' => null,
            ];
        }

        $fee = $this->model->where('type', 'event')->where('is_default', true)->first();

        // Pastikan fee ditemukan
        if (!$fee) {
            return [
                'value' => null,
                'label' => null,
            ];
        }

        return [
            'value' => $fee->id,
            'label' => $fee->name . ' (Rp ' . number_format($fee->value, 0, ',', '.') . ')',
        ];
    }

    public function eventDate(string $uuid)
    {
        // Ambil event berdasarkan UUID
        $event = $this->event->where('uuid', $uuid)->first();

        if (!$event) {
            return response()->json(['error' => 'Event not found'], 404);
        }

        $dates = [];
        $startDate = Carbon::parse($event->date);
        $endDate = Carbon::parse($event->due_date);

        // Jika due_date lebih besar dari date, generate semua tanggal diantara keduanya
        if ($endDate->gt($startDate)) {
            $currentDate = $startDate;
            $dayCount = 1;

            while ($currentDate->lte($endDate)) {
                $dates[] = [
                    'value' => $currentDate->format('Y-m-d'),
                    'label' => 'Day ' . $dayCount . ' (' . $currentDate->format('d/m/y') . ')'
                ];
                $currentDate->addDay();
                $dayCount++;
            }
        } else {
            // Jika hanya satu tanggal, tambahkan satu entri
            $dates[] = [
                'value' => $startDate->format('Y-m-d'),
                'label' => 'Day 1 (' . $startDate->format('d/m/y') . ')'
            ];
        }

        return $dates;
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

    public function getDateSession(string $eventUuid, $date)
    {
        $event = $this->event->where('uuid', $eventUuid)->first();

        $this->handleResourceNotExist($event);

        $sessionPromotionView = DB::table('session_promotions_view')
            ->where('event_id', $event->id)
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

    public function eventDateUuid(string $eventuuid)
    {
        // Ambil class berdasarkan ID
        $event = $this->event::where('uuid', $eventuuid)->first();

        $this->handleResourceNotExist($event);

        $date = Carbon::parse($event->date)->format('Y-m-d');
        $dueDate = Carbon::parse($event->due_date)->format('Y-m-d');

        // Return data date dan due_date
        return [
            'date' => $date,
            'due_date' => $dueDate
        ];
    }
}
