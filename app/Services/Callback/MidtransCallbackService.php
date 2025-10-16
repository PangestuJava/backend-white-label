<?php

namespace App\Services\Callback;

use Carbon\Carbon;
use App\Models\Session;
use App\Models\Participant;
use App\Models\TourVoucher;
use App\Models\Transaction;
use App\Models\EventVoucher;
use App\Jobs\SendPaymentEmail;
use App\Models\TourParticipant;
use App\Models\EventTransaction;
use App\Models\SessionPromotion;
use App\Models\TicketTourHasQuota;
use App\Models\TicketTourPromotion;
use App\Traits\Http\HasHttpResponse;
use App\Jobs\SendInvoiceTransactionEventEmail;

/**
 * Class MidtransCallbackService.
 */
class MidtransCallbackService
{
    use HasHttpResponse;

    protected $notification;
    protected $order;
    protected $serverKey;
    protected $remainder;
    protected $transactionModel;

    public function __construct(Transaction $transaction)
    {
        // parent::__construct();

        $this->transactionModel = $transaction;

        $this->_handleNotification();
    }

    public function callbackPaymentGateway()
    {
        $this->handleErrorCondition(!$this->isSignatureKeyVerified(), 'Invalid signature key.', 403);

        $transactionStatus = $this->notification->transaction_status;

        // Ambil bank dari va_numbers
        $bank = isset($this->notification->va_numbers[0]->bank) ? $this->notification->va_numbers[0]->bank : $this->notification->payment_type;

        if ($transactionStatus === 'capture' || $transactionStatus === 'settlement') {
            if ($this->order->status === 'expired') {
                $this->handleExpiredTransaction($this->order);
            }
            if ($this->order->channel != null) {
                $this->order->update([
                    'status' => 'PAID',
                    'paid_at' => Carbon::now()
                ]);
            } else {
                $this->order->update([
                    'status' => 'PAID',
                    'channel' => $bank,
                    'paid_at' => Carbon::now()
                ]);
            }

            if ($this->order->eventTransaction) {
                $this->dispatchEmails($this->order->eventTransaction->id);
            }
        }

        return response()->json(['success' => true, 'message' => 'Notification processed successfully.']);
    }

    public function isSignatureKeyVerified()
    {
        $orderId = $this->notification->order_id;
        $statusCode = $this->notification->status_code;
        $grossAmount = $this->notification->gross_amount;
        $serverKey = $this->serverKey;

        $input = $orderId . $statusCode . $grossAmount . $serverKey;
        $localSignature = openssl_digest($input, 'sha512');

        return $localSignature === $this->notification->signature_key;
    }

    protected function _createLocalSignatureKey()
    {
        $orderId = $this->order->transaction_number;

        $statusCode = $this->notification->status_code;

        $grossAmount = $this->order->total_price;

        $serverKey = $this->serverKey;

        $input = $orderId . '-' . $this->remainder . $statusCode . $grossAmount . $serverKey;

        $signature = openssl_digest($input, 'sha512');

        return $signature;
    }

    protected function _handleNotification()
    {
        $payload = file_get_contents('php://input');
        $this->notification = json_decode($payload);

        $this->handleErrorCondition(!isset($this->notification->order_id), "Invalid notification payload: Missing order_id.");

        $orderNumber = $this->notification->order_id;
        $parts = explode('-', $orderNumber);
        $orderNumber = $parts[0];
        $this->remainder = $parts[1] ?? null;

        $this->order = Transaction::where('transaction_number', $orderNumber)->first();

        $this->handleErrorCondition(!$this->order, "Transaction not found.");

        $tourTransaction = $this->order->tourTransaction;
        $eventTransaction = $this->order->eventTransaction;

        $this->handleErrorCondition(!$tourTransaction && !$eventTransaction, "Neither tour transaction or event transaction found.", 404);
        // $this->handleErrorCondition(!$eventTransaction, "Neither tour transaction nor event transaction found.", 404);

        $this->serverKey = config('midtrans.server_key');
        $this->handleErrorCondition(!$this->serverKey, "Server key is not set.", 500);
    }

    protected function _restoreQuota()
    {
        $tourTransaction = $this->order->tourTransaction;
        $eventTransaction = $this->order->eventTransaction;

        if ($tourTransaction) {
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
                    $ticketTourQuota->increment($incrementField, $tourTransaction->ticket);
                }
            }
        }

        if ($eventTransaction) {
            foreach ($eventTransaction->participants as $participant) {
                $resources = [
                    Session::where('id', $participant->session_id)->lockForUpdate()->first(),
                    SessionPromotion::where('id', $participant->session_promotion_id)->lockForUpdate()->first(),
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
    }

    private function dispatchEmails($eventTransactionId)
    {
        $participants = Participant::where('event_transaction_id', $eventTransactionId)->get();
        $eventTransaction = EventTransaction::where('id', $eventTransactionId)->first();

        SendInvoiceTransactionEventEmail::dispatch($eventTransaction);

        foreach ($participants as $participant) {
            dispatch(new SendPaymentEmail($participant));
        }
    }

    private function handleExpiredTransaction($transaction)
    {
        foreach ($transaction->eventTransaction->participants as $participant) {
            $resources = [
                Session::where('id', $participant->session_id)->lockForUpdate()->first(),
                SessionPromotion::where('id', $participant->session_promotion_id)->lockForUpdate()->first(),
                EventVoucher::where('id', $participant->event_voucher_id)->lockForUpdate()->first()
            ];

            foreach ($resources as $resource) {
                if ($resource) {

                    if ($resource->quota <= 0) {
                        return response()->json([
                            'status' => 'failed',
                            'message' => 'Quota has already reached 0 for ' . get_class($resource) . ' ID: ' . $resource->id
                        ], 400);
                    }

                    $resource->decrement('quota');
                }
            }
        }

        return null;
    }
}
