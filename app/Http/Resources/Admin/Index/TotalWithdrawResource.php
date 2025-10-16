<?php

namespace App\Http\Resources\Admin\Index;

use Carbon\Carbon;
use App\Models\Withdraw;
use Illuminate\Http\Request;
use App\Models\TransactionView;
use App\Models\WithdrawFee;
use Illuminate\Http\Resources\Json\JsonResource;

class TotalWithdrawResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        $twoDaysAgo = Carbon::now()->subDays(2)->startOfDay();
        $now = Carbon::now();

        // Query untuk realSaldo
        $realSaldo = TransactionView::where('company_id', $this->id)
            ->where('paid_at', '<=', $twoDaysAgo)
            ->sum('total_price_after_fee');

        $withdraw = Withdraw::where('company_id', $this->id)
            ->where('status', '!=', 'failed')
            ->sum('amount');

        // Query untuk outstanding
        $outStanding = TransactionView::where('company_id', $this->id)
            ->whereBetween('paid_at', [$twoDaysAgo, $now])
            ->sum('total_price_after_fee');

        return [
            'real' => floor($realSaldo - $withdraw),
            'outstanding' => floor($outStanding),
        ];
    }
}
