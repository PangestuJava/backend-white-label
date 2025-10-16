<?php

namespace App\Services\Admin;

use Carbon\Carbon;
use App\Models\Company;
use App\Models\Withdraw;
use App\Models\Participant;
use App\Models\Transaction;
use App\Models\WithdrawFee;
use App\Traits\HasBasicCrud;
use App\Traits\HasBasicSearch;
use App\Models\TransactionView;
use Illuminate\Support\Facades\DB;
use App\Traits\Http\HasHttpResponse;
use App\Jobs\SendWithdrawStatusEmail;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class WIthdrawService.
 */
class WithdrawService
{
    use HasBasicCrud, HasHttpResponse, HasBasicSearch;

    protected $model;

    protected $company;

    protected $fee;

    public function __construct(Withdraw $withdraw, Company $company, WithdrawFee $fee)
    {
        $this->model = $withdraw;

        $this->company = $company;

        $this->fee = $fee;
    }

    public function indexWithdraw(?string $search = null, int $perPage = 10): LengthAwarePaginator
    {
        $companies = $this->company
            ->when($search, function ($query, $search) {
                $query->where('name', 'LIKE', "%{$search}%");
            })
            ->with(['withdraws' => function ($query) {
                $query->whereIn('status', ['request', 'progress']) // Hanya menampilkan request & progress
                    ->orderBy('created_at', 'asc');
            }])
            ->withCount(['withdraws as has_request' => function ($query) {
                $query->whereIn('status', ['request', 'progress']);
            }])
            ->orderByDesc('has_request')
            ->orderBy('created_at', 'asc');

        return $companies->paginate($perPage);
    }


    public function totalWithdraw($uuid)
    {
        $company = $this->company->where('uuid', $uuid)->first();

        $this->handleResourceNotExist($company);

        return $company;
    }

    public function getSaldo(?string $search = null, string $uuid)
    {
        $company = $this->company->where('uuid', $uuid)->first();

        $this->handleResourceNotExist($company);

        $withdraw = $this->model->where('company_id', $company->id)
            ->when($search, function ($query, $search) {
                $query->where('notes', 'LIKE', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return $withdraw;
    }

    public function updateStatus(string $uuid, array $data)
    {
        $entity = $this->findByUuid($uuid);

        $this->handleErrorCondition(in_array($entity->status, ['failed', 'success']), "Update is not allowed for a completed or failed transaction.", 400);

        $company = $entity->company->companyAccount;

        if ($data['status'] == 'failed') {
            $start = Carbon::parse($entity->start_date)->startOfDay();
            $end = Carbon::parse($entity->end_date)->endOfDay();

            Transaction::whereHas('eventTransaction.event', function ($query) use ($entity) {
                $query->where('company_id', $entity->company_id);
            })
                ->whereBetween('paid_at', [$start, $end])
                ->update([
                    'withdraw_id' => null,
                    'is_withdraw' => false
                ]);

            $transactionIds = Transaction::whereHas('eventTransaction.event', function ($query) use ($entity) {
                $query->where('company_id', $entity->company_id);
            })->whereBetween('paid_at', [$start, $end])
                ->pluck('event_transaction_id');

            // 3. Update event_transactions berdasarkan transaction_ids
            DB::table('event_transactions')
                ->whereIn('id', $transactionIds)
                ->update(['withdraw_id' => null]);

            DB::table('participants')
                ->whereIn('event_transaction_id', $transactionIds)
                ->update(['withdraw_id' => null]);
        }

        if ($company) {
            SendWithdrawStatusEmail::dispatch($company, $entity);
        }

        $entity->update($data);

        return $entity;
    }

    public function detailHistory(string $uuid, int $perPage = 10)
    {
        $withdraw = $this->findByUuid($uuid);

        // Pagination langsung di query database
        $participants = Participant::whereHas('eventTransaction.transactions', function ($query) use ($withdraw) {
            $query->where('channel', '!=', 'free')
                ->whereHas('eventTransaction.event', function ($query) use ($withdraw) {
                    $query->where('company_id', $withdraw->company_id);
                });
        })
            ->where('withdraw_id', $withdraw->id)
            ->with(['eventTransaction.transactions', 'eventTransaction.event'])
            ->paginate($perPage); // PAGINATION LANGSUNG DARI DATABASE

        return $participants;
    }

    /**
     * Helper function untuk paginate Collection
     */
    private function paginateCollection($items, $perPage = 10)
    {
        $page = request()->get('page', 1);
        $perPage = request()->get('per_page', $perPage);
        $offset = ($page - 1) * $perPage;

        $paginatedItems = collect($items)->slice($offset, $perPage)->values();

        return new LengthAwarePaginator(
            $paginatedItems,
            count($items),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );
    }

    public function getFee(?string $search = null, string $uuid)
    {
        $company = $this->company->where('uuid', $uuid)->first();

        $this->handleResourceNotExist($company);

        $fee = $this->fee->where('company_id', $company->id)
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('notes', 'LIKE', "%{$search}%")
                        ->orWhere('status', 'LIKE', "%{$search}%")
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'LIKE', "%{$search}%");
                        })
                        ->orWhereDate('created_at', $search);
                });
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return $fee;
    }

    public function createFee(string $uuid, array $data)
    {
        $company = $this->company->where('uuid', $uuid)->first();
        $this->handleResourceNotExist($company);

        $data['company_id'] = $company->id;
        $data['user_id'] = auth()->user()->id;
        $data['method'] = 'reguler';
        $data['bank_account'] = null;
        $data['account_name'] = null;
        $data['account_number'] = null;
        $data['status'] = 'success';

        // Query untuk realSaldo
        $realSaldo = TransactionView::where('company_id', $company->id)
            ->where('created_at', '<=', Carbon::now()->subDays(2))
            ->sum('fee_event');

        $pgFeeGap = TransactionView::where('company_id', $company->id)
            ->where('created_at', '<=', Carbon::now()->subDays(2))
            ->sum('pg_fee_gap');

        $fee = $this->fee->where('company_id', $company->id)
            ->where('status', '!=', 'failed')
            ->sum('amount');

        $data['fee'] = floor($realSaldo + $pgFeeGap - $fee);

        $this->handleErrorCondition(floor($realSaldo + $pgFeeGap - $fee) < $data['amount'], 'You do not have enough balance. '  . 'Your fee Rp.' . floor($realSaldo + $pgFeeGap - $fee));

        $fee = $this->fee->create($data);

        return $fee;
    }
}
