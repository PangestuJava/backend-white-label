<?php

namespace App\Services\Company;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Withdraw;
use App\Models\Transaction;
use App\Traits\HasBasicCrud;
use App\Jobs\SendWithdrawEmail;
use App\Models\TransactionView;
use App\Mail\WithdrawRequestMail;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Support\Facades\Mail;
use App\Jobs\SendWithdrawRequestEmail;

/**
 * Class CompanyDashboardService.
 */
class CompanyDashboardService
{
    use HasBasicCrud, HasHttpResponse;

    protected $model;

    protected $user;

    protected $withdraw;

    public function __construct(TransactionView $transactionView, User $user, Withdraw $withdraw)
    {
        $this->model = $transactionView;

        $this->user = $user;

        $this->withdraw = $withdraw;
    }

    public function totalWithdraw()
    {
        $company = auth()->user()->companyAccount;

        $this->handleResourceNotExist($company, 'You do not have access to this resource.');

        // $transactionView = $this->model->where('company_id', $company->id)->get();

        return $company;
    }

    public function indexWithdraw()
    {
        $company = auth()->user()->companyAccount;

        $withdraw = $this->withdraw->where('company_id', $company->id)->orderBy('created_at', 'desc')->get();

        $this->handleResourceNotExist($withdraw, 'You do not have access to this resource.');

        return $withdraw;
    }

    public function createWithdraw(array $data)
    {
        $user = auth()->user();
        $twoDaysAgo = Carbon::now()->subDays(2);

        $this->handleErrorCondition(auth()->user()->companyAccount->contract === null, 'The contract must be uploaded before proceeding.');

        $data['company_id'] = $user->companyAccount->id;
        $data['user_id'] = $user->id;
        $data['bank_name'] = $user->companyAccount->bank_name;
        $data['bank_account_name'] = $user->companyAccount->bank_account_name;
        $data['bank_account_number'] = $user->companyAccount->bank_account_number;

        $startDate = Carbon::parse($data['start_date'])->startOfDay();
        $endDate = Carbon::parse($data['end_date'])->endOfDay();

        $this->handleErrorCondition(
            $endDate->greaterThan($twoDaysAgo->startOfDay()),
            'The end date must be at least 2 days before today.'
        );

        DB::beginTransaction();

        try {
            // Query untuk realSaldo
            $realSaldo = TransactionView::where('company_id', $user->companyAccount->id)
                ->where('paid_at', '<=', $twoDaysAgo->startOfDay())
                ->sum('total_price_after_fee');

            $withdraw = Withdraw::where('company_id', $user->companyAccount->id)
                ->where('status', '!=', 'failed')
                ->sum('amount');

            $data['income'] = $realSaldo - $withdraw;

            $totalAmount = TransactionView::where('company_id', $user->companyAccount->id)
                ->whereBetween('paid_at', [$startDate, $endDate])
                ->where('is_withdraw', false)
                ->sum('total_price_after_fee');

            $data['amount'] = $totalAmount;

            $this->handleErrorCondition($totalAmount == 0, 'You cannot create a withdrawal request with zero balance.');

            $this->handleErrorCondition(round($realSaldo - $withdraw) < round($data['amount']), 'You do not have enough balance. Your saldo Rp.' . floor($realSaldo - $withdraw));

            // Simpan data withdraw
            $withdraw = $this->withdraw->create($data);

            Transaction::whereHas('eventTransaction.event', function ($query) use ($user) {
                $query->where('company_id', $user->companyAccount->id);
            })->whereBetween('paid_at', [$startDate, $endDate])
                ->update([
                    'withdraw_id' => $withdraw->id,
                    'is_withdraw' => true
                ]);

            // 2. Get transaction IDs yang sudah diupdate
            $transactionIds = Transaction::whereHas('eventTransaction.event', function ($query) use ($user) {
                $query->where('company_id', $user->companyAccount->id);
            })->whereBetween('paid_at', [$startDate, $endDate])
                ->pluck('event_transaction_id');

            // 3. Update event_transactions berdasarkan transaction_ids
            DB::table('event_transactions')
                ->whereIn('id', $transactionIds)
                ->update(['withdraw_id' => $withdraw->id]);

            DB::table('participants')
                ->whereIn('event_transaction_id', $transactionIds)
                ->update(['withdraw_id' => $withdraw->id]);

            // Kirim email ke semua user dengan role "Accounting"
            $accountingUsers = Role::where('name', 'Accounting')->first()?->users()->get();
            $this->handleResourceNotExist($accountingUsers, 'Role Accounting not Found.');

            if ($accountingUsers) {
                foreach ($accountingUsers as $accountingUser) {
                    SendWithdrawRequestEmail::dispatch($accountingUser, $withdraw);
                }
            }

            DB::commit();

            return $withdraw;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
