<?php

namespace App\Services\Company;

use Carbon\Carbon;
use App\Models\Event;
use App\Traits\HasBasicCrud;
use App\Models\TransactionView;
use Illuminate\Support\Facades\DB;
use App\Traits\Http\HasHttpResponse;

/**
 * Class CompanyGetService.
 */
class CompanyGetService
{
    use HasBasicCrud, HasHttpResponse;

    protected $model;

    public function __construct(Event $event)
    {
        $this->model = $event;
    }

    public function eventDate(string $uuid)
    {
        // Ambil event berdasarkan UUID
        $event = $this->model->where('uuid', $uuid)->first();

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

    public function eventDateUuid(string $eventuuid)
    {
        // Ambil class berdasarkan ID
        $event = $this->model::where('uuid', $eventuuid)->first();

        $this->handleResourceNotExist($event);

        $date = Carbon::parse($event->date)->format('Y-m-d');
        $dueDate = Carbon::parse($event->due_date)->format('Y-m-d');

        // Return data date dan due_date
        return [
            'date' => $date,
            'due_date' => $dueDate
        ];
    }

    public function getDateSession(string $eventUuid, $date)
    {
        $event = $this->model->where('uuid', $eventUuid)->first();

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

    public function getIncomeWithdraw(array $data)
    {
        $user = auth()->user();

        $startDate = Carbon::parse($data['start_date'])->startOfDay();
        $endDate = Carbon::parse($data['end_date'])->endOfDay();

        $totalAmount = TransactionView::where('company_id', $user->companyAccount->id)
            ->whereBetween('paid_at', [$startDate, $endDate])
            ->where('is_withdraw', false)
            ->sum('total_price_after_fee');

        return $totalAmount;
    }
}
