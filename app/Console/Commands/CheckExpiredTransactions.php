<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Session;
use App\Models\TourVoucher;
use App\Models\Transaction;
use App\Models\EventVoucher;
use App\Models\TourParticipant;
use Illuminate\Console\Command;
use App\Models\SessionPromotion;
use App\Models\TicketTourHasQuota;
use Illuminate\Support\Facades\DB;
use App\Models\TicketTourPromotion;
use App\Jobs\SendInvoiceTransactionEventEmail;

class CheckExpiredTransactions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'transactions:check-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for expired transactions and update their status';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expiredTransactions = Transaction::where('status', 'unpaid')
            ->where(DB::raw('DATE_ADD(billing_due_date, INTERVAL 5 MINUTE)'), '<', Carbon::now())
            ->with(['eventTransaction.participants', 'eventTransaction.eventVoucher', 'tourTransaction'])
            ->get();

        foreach ($expiredTransactions as $transaction) {
            DB::transaction(function () use ($transaction) {
                if ($transaction->eventTransaction) {
                    $transaction->update(['status' => 'expired']);

                    SendInvoiceTransactionEventEmail::dispatch($transaction->eventTransaction);

                    foreach ($transaction->eventTransaction->participants as $participant) {
                        $session = Session::where('id', $participant->session_id)->lockForUpdate()->first();
                        $session->updateQuota(1, 'Returning expired sessions');

                        $resources = [
                            SessionPromotion::where('id', $participant->session_promotion_id)->lockForUpdate()->first()
                        ];

                        if ($participant->event_voucher_id) {
                            $resources[] = EventVoucher::where('id', $participant->event_voucher_id)->lockForUpdate()->first();
                        }

                        foreach ($resources as $resource) {
                            if ($resource) {
                                $resource->increment('quota');
                            }
                        }
                    }
                }

                // for tour
                if ($transaction->tourTransaction) {
                    $tourTransaction = $transaction->tourTransaction;

                    if ($tourTransaction->ticket_tour_promotion_id) {
                        TicketTourPromotion::where('id', $tourTransaction->ticket_tour_promotion_id)
                            ->increment('quota', $tourTransaction->total_ticket);
                    }

                    if ($tourTransaction->tour_voucher_id) {
                        TourVoucher::where('id', $tourTransaction->tour_voucher_id)
                            ->increment('quota', $tourTransaction->total_ticket);
                    }

                    $ticketTourQuota = TicketTourHasQuota::where('ticket_tour_id', $tourTransaction->ticket_tour_id)
                        ->where('date', $tourTransaction->date_booking)
                        ->first();

                    if ($ticketTourQuota) {
                        if ($tourTransaction->type === 'single') {
                            $participants = TourParticipant::where('tour_transaction_id', $tourTransaction->id)->get();
                            foreach ($participants as $participant) {
                                $incrementField = $participant->citizenship === 'ID_Indonesia' ? 'quota_domestic' : 'quota_foreigner';
                                $ticketTourQuota->increment($incrementField, 1);
                            }
                        } elseif ($tourTransaction->type === 'group') {
                            $incrementField = $tourTransaction->citizenship === 'ID_Indonesia' ? 'quota_domestic' : 'quota_foreigner';
                            $ticketTourQuota->increment($incrementField, $tourTransaction->total_ticket);
                        }
                    }

                    $transaction->update(['status' => 'expired']);
                }
            });
        }

        $this->info('Expired transactions have been updated.');
    }
}
