<?php

namespace App\Services\Company;

use Carbon\Carbon;
use App\Models\Brand;
use App\Models\Event;
use App\Models\Classes;
use App\Models\Session;
use App\Models\Withdraw;
use App\Models\Transaction;
use App\Traits\HasBasicCrud;
use App\Traits\Http\HasHttpResponse;

/**
 * Class CompanyListService.
 */
class CompanyListService
{
    use HasBasicCrud, HasHttpResponse;

    protected $event;

    protected $class;

    protected $brand;

    protected $session;

    protected $transaction;

    public function __construct(Event $event, Classes $class, Brand $brand, Session $session, Transaction $transaction)
    {
        $this->event = $event;

        $this->class = $class;

        $this->brand = $brand;

        $this->session = $session;

        $this->transaction = $transaction;
    }

    public function getMyBrands()
    {
        $companyAccountId = auth()->user()->companyAccount?->id;
        $companyIds = auth()->user()->companies?->pluck('id') ?? [];

        $queryBuilder = $this->brand->where('approval', 'approve')
            ->when($companyAccountId, function ($query) use ($companyAccountId) {
                $query->where('company_id', $companyAccountId);
            })
            ->when(!$companyAccountId && !empty($companyIds), function ($query) use ($companyIds) {
                $query->whereIn('company_id', $companyIds);
            })
            ->newQuery();

        return $queryBuilder->get(['id', 'name', 'slug'])
            ->map(function ($brand) {
                return [
                    'value' => $brand->id,
                    'label' => $brand->name,
                ];
            });
    }

    public function getMyClasses(string $uuid)
    {
        $event = $this->event->where('uuid', $uuid)->first();

        $this->handleResourceNotExist($event);

        $classes = $this->class->where('event_id', $event->id)->get();

        return $classes->map(function ($class) {
            return [
                'value' => $class->id,
                'label' => $class->name,
            ];
        });
    }

    public function getMySessions(string $uuid)
    {
        $event = $this->event->where('uuid', $uuid)->first();

        $this->handleResourceNotExist($event);

        $sessions = $this->session->where('event_id', $event->id)->get();

        return $sessions->map(function ($class) {
            return [
                'value' => $class->id,
                'label' => $class->name,
            ];
        });
    }

    public function getMyWithdraw()
    {
        $twoDaysAgo = Carbon::now()->subDays(2)->startOfDay();
        $company = auth()->user()->companyAccount;

        $this->handleResourceNotExist($company, 'You do not have access to this resource.');

        $paidDates = Transaction::whereHas('eventTransaction.event', function ($query) use ($company) {
            $query->where('company_id', $company->id);
        })
            ->where('is_withdraw', false)
            ->where('status', 'paid')
            ->whereNotNull('channel')
            ->whereNotNull('paid_at')
            ->where('paid_at', '<=', $twoDaysAgo)
            ->distinct()
            ->pluck('paid_at')
            ->map(fn($date) => Carbon::parse($date)->toDateString())
            ->unique()
            ->values();

        // Ambil semua rentang tanggal withdraw perusahaan ini
        $withdrawRanges = Withdraw::where('company_id', $company->id)
            ->get(['start_date', 'end_date', 'status']) // tambahkan status
            ->filter(fn($withdraw) => $withdraw->status !== 'failed') // filter di level collection
            ->map(fn($withdraw) => [
                'start' => Carbon::parse($withdraw->start_date)->toDateString(),
                'end'   => Carbon::parse($withdraw->end_date)->toDateString(),
            ]);

        // Filter tanggal yang tidak masuk dalam rentang withdraw
        $availableDates = $paidDates->reject(function ($date) use ($withdrawRanges) {
            return $withdrawRanges->contains(fn($range) => $date >= $range['start'] && $date <= $range['end']);
        })->values();

        return $availableDates;
    }
}
