<?php

namespace App\Services\User;

use App\Models\Event;
use App\Models\Classes;
use App\Models\Session;
use App\Models\Participant;
use App\Traits\HasBasicCrud;
use App\Traits\HasBasicSearch;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * Class UserIncomeService.
 */
class UserIncomeService
{
    use HasBasicCrud, HasHttpResponse, HasBasicSearch;

    protected $classes;

    protected $event, $session, $participant;

    public function __construct(Classes $classes, Session $session, Event $event, Participant $participant)
    {
        $this->classes = $classes;

        $this->event = $event;

        $this->session = $session;

        $this->participant = $participant;
    }

    public function getIncome(string $uuid, ?string $type = 'classes', ?string $sort = 'desc', array $relations = [], int $perPage = 10)
    {
        $event = $this->event->where('uuid', $uuid)->first();

        $totalFee = 0;
        $totalPgFee = 0;
        $totalTax = 0;
        $totalIncome = 0;

        if ($type === 'classes') {
            // Income per Class
            $participant = $this->participant->where('event_id', $event->id)
                ->where('is_checkout', true)
                ->where('is_free', false)
                ->whereHas('eventTransaction', function ($query) {
                    $query->where('is_checkout', true);
                    $query->whereHas('transactions', function ($query) {
                        $query->where('status', 'paid');
                    });
                })->get();

            $income = $participant->groupBy('class_id')->map(function ($group) use (&$totalFee, &$totalIncome, &$totalPgFee, &$totalTax) {
                $classIncome = $group->sum(function ($participant) {
                    $priceAfterVoucher = $participant->total;
                    return max($priceAfterVoucher, 0);
                });

                $classFee = $group->sum('fee');
                $pgFee = $group->sum('pg_fee');
                $tax = $group->sum('tax_value');
                $totalFee += $classFee;
                $totalPgFee += $pgFee;
                $totalTax += $tax;
                $totalIncome += $classIncome;

                return [
                    'id' => $group->first()->class_id,
                    'name' => $group->first()->classes->name,
                    'income' => round($classIncome),
                ];
            })->values();
        } elseif ($type === 'sessions') {
            // Inisialisasi total_fee dan total_income
            $totalFee = 0;
            $totalPgFee = 0;
            $totalTax = 0;
            $totalIncome = 0;

            // Income per Session
            $classes = $this->classes->where('event_id', $event->id)->get();
            $income = collect();

            foreach ($classes as $class) {
                $sessions = $this->session->where('classes_id', $class->id)->get();

                foreach ($sessions as $session) {
                    // Ambil semua participant
                    $participants = $this->participant
                        ->where('session_id', $session->id)
                        ->where('is_checkout', true)
                        ->where('is_free', false)
                        ->whereHas('eventTransaction', function ($query) {
                            $query->where('is_checkout', true);
                            $query->whereHas('transactions', function ($query) {
                                $query->where('status', 'paid');
                            });
                        })->get();

                    // Hitung total income untuk session ini
                    $sessionIncome = $participants->sum(function ($participant) {
                        $priceAfterVoucher = $participant->total;
                        return max($priceAfterVoucher, 0);
                    });

                    // Hitung total fee untuk session ini
                    $sessionFee = $participants->sum('fee');
                    $pgFee = $participants->sum('pg_fee');
                    $tax = $participants->sum('tax_value');

                    // Tambahkan ke total akumulasi
                    $totalIncome += $sessionIncome;
                    $totalFee += $sessionFee;
                    $totalPgFee += $pgFee;
                    $totalTax += $tax;

                    $income->push([
                        'id' => $session->id,
                        'name' => $class->name . ' - ' . $session->name,
                        'income' => round($sessionIncome),
                    ]);
                }
            }
        } else {
            return response()->json(['error' => 'Invalid type'], 400);
        }

        if ($sort === 'asc') {
            $income = $income->sortBy('income');
        } else {
            $income = $income->sortByDesc('income');
        }

        // Paginate the result
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentPageItems = $income->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $paginator = new LengthAwarePaginator(
            $currentPageItems,
            $income->count(),
            $perPage,
            $currentPage,
            ['path' => LengthAwarePaginator::resolveCurrentPath()]
        );

        return [
            'total_fee' => $totalFee,
            'total_pg_fee' => $totalPgFee,
            'total_tax' => $totalTax,
            'total_income' => $totalIncome + $totalTax - $totalFee - $totalPgFee,
            'items' => $paginator->items(),
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'from' => $paginator->firstItem(),
                'last_page' => $paginator->lastPage(),
                'path' => $paginator->path(),
                'per_page' => $paginator->perPage(),
                'to' => $paginator->lastItem(),
                'total' => $paginator->total(),
            ],
            'links' => [
                'first' => $paginator->url(1),
                'last' => $paginator->url($paginator->lastPage()),
                'prev' => $paginator->previousPageUrl(),
                'next' => $paginator->nextPageUrl(),
            ],
        ];
    }
}
