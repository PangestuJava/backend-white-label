<?php

namespace App\Services\Company;

use Carbon\Carbon;
use App\Models\Event;
use App\Models\EventVisit;
use App\Traits\HasBasicCrud;
use App\Models\EventTransaction;
use App\Traits\Http\HasHttpResponse;

/**
 * Class CompanyAnalyticService.
 */
class CompanyAnalyticService
{
    use HasBasicCrud, HasHttpResponse;

    protected $model;

    protected $event;

    public function __construct(Event $event, EventTransaction $eventTransaction)
    {
        $this->model = $eventTransaction;

        $this->event = $event;
    }

    public function getAnalyticData(array $data, string $uuid)
    {
        // $cacheKey = "analytics:$uuid";

        // return Cache::rememberForever($cacheKey, function () use ($data, $uuid) {
        $event = $this->event->where('uuid', $uuid)->first();
        $this->handleResourceNotExist($event);

        // Query transaksi yang sudah paid & memiliki channel
        $eventTransactions = $this->model
            ->where('event_id', $event->id)
            ->where('is_checkout', true)
            ->whereHas('transactions', function ($query) use ($data) {
                $query->where('status', 'paid')->whereNotNull('channel');

                if (!empty($data['start_date']) && !empty($data['end_date'])) {
                    $query->whereBetween('paid_at', [$data['start_date'] . ' 00:00:00', $data['end_date'] . ' 23:59:59']);
                }
            })
            ->with(['transactions', 'participants', 'event', 'eventVoucher'])
            ->get();

        $totalIncome = 0;

        foreach ($eventTransactions as $eventTransaction) {
            foreach ($eventTransaction->participants as $participant) {
                $hasPaidTransaction = $eventTransaction->transactions->where('channel', '!=', 'free');

                if (!$hasPaidTransaction) {
                    continue;
                }

                $priceAfterVoucher = $participant->total - $participant->pg_fee - $participant->fee;
                $finalIncome = max($priceAfterVoucher, 0);

                $totalIncome += $finalIncome;
            }
        }

        $totalTransaction = $eventTransactions->count();

        $totalClick = EventVisit::where('event_id', $event->id)
            ->when(!empty($data['start_date']) && !empty($data['end_date']), function ($query) use ($data) {
                $query->whereBetween('created_at', [Carbon::parse($data['start_date'])->startOfDay(), Carbon::parse($data['end_date'])->endOfDay()]);
            })
            ->count();

        $checkinData = $eventTransactions->flatMap->participants
            ->groupBy('session_id')
            ->map(function ($participants, $sessionId) {
                return [
                    'name' => optional($participants->first()->session)->name ?? 'Unknown Session',
                    'total_checkin' => $participants->whereNotNull('check_in')->count(),
                    'not_checkin' => $participants->whereNull('check_in')->count(),
                ];
            })
            ->sortByDesc('total_checkin')
            ->values();

        $categories = $checkinData->pluck('name')->toArray();
        $values = [
            ['name' => 'Successfully Check In', 'data' => $checkinData->pluck('total_checkin')->toArray()],
            ['name' => 'Not Checked In', 'data' => $checkinData->pluck('not_checkin')->toArray()],
        ];

        $withoutPromo = $eventTransactions->flatMap->participants
            ->whereNull('event_voucher_id')
            ->count();

        $promoData = $eventTransactions->flatMap->participants
            ->filter(fn($participant) => $participant->event_voucher_id !== null)
            ->groupBy('event_voucher_id')
            ->map(function ($items) {
                return [
                    'voucher_name' => optional($items->first()->eventVoucher)->name ?? 'Unknown Voucher',
                    'total_used' => $items->count(),
                ];
            })
            ->sortByDesc('total_used')
            ->values();

        $payment_method = $eventTransactions->map(fn($event) => $event->transactions)
            ->flatten()
            ->whereNotNull('channel')
            ->groupBy('channel')
            ->map(fn($items) => $items->sum(fn($transaction) => optional($transaction->eventTransaction->participants)->count() ?? 0))
            ->sortDesc();

        $ticket_data = $eventTransactions->flatMap->participants
            ->groupBy('session_id')
            ->mapWithKeys(fn($items, $sessionId) => [
                optional($items->first()->session)->name => $items->count()
            ])->sortDesc();

        return [$totalIncome, $totalTransaction, $totalClick, $categories, $values, $withoutPromo, $promoData, $payment_method, $ticket_data];
        // });
    }
}
