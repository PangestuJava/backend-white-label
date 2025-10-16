<?php

namespace App\Http\Controllers\Public;

use App\Models\Fee;
use App\Models\Event;
use App\Models\Classes;
use App\Models\Company;
use App\Models\Session;
use App\Models\TicketTour;
use App\Models\Participant;
use App\Models\Transaction;
use Illuminate\Support\Str;
use App\Models\EventTransaction;
use App\Models\SessionQuotaHistory;
use App\Http\Controllers\Controller;

class PublicHitController extends Controller
{
    public function event_id()
    {
        $sessions = Session::where('event_id', null)->get();

        foreach ($sessions as $session) {
            $event_id = $session->classes->event_id;

            $session->update([
                'event_id' => $event_id,
            ]);
        }
    }

    public function anjay()
    {
        $eventTransactions = EventTransaction::whereNotNull('event_voucher_id')->get();

        foreach ($eventTransactions as $eventTransaction) {
            $participants = Participant::where('event_transaction_id', $eventTransaction->id)->get();

            if ($participants->count() > 0) {
                $promoPerParticipant = $eventTransaction->promo / $participants->count();

                foreach ($participants as $participant) {
                    $price_voucher = $participant->price - $promoPerParticipant;

                    $participant->update([
                        'event_voucher_id' => $eventTransaction->event_voucher_id,
                        'voucher' => $promoPerParticipant,
                        'price_voucher' => $price_voucher,
                    ]);
                }
            }
        }
    }

    public function anjays()
    {
        $transactions = Transaction::whereNotNull('event_transaction_id')->get();

        foreach ($transactions as $transaction) {
            $transaction->update([
                'source_type' => 'event'
            ]);
        }
    }

    public function session_history()
    {
        $existingSessions = Session::all();

        foreach ($existingSessions as $session) {
            SessionQuotaHistory::firstOrCreate(
                ['session_id' => $session->id], // Kondisi untuk mengecek keberadaan data
                [
                    'quota_change' => 0,
                    'remaining_quota' => $session->quota,
                    'reason' => 'Initial entry for existing session',
                ]
            );
        }
    }

    public function ticketTourUuid()
    {
        $recordsWithoutUuid = TicketTour::whereNull('uuid')->get();

        foreach ($recordsWithoutUuid as $record) {
            // Update kolom UUID dengan nilai baru
            $record->uuid = Str::uuid()->toString();
            $record->save();
        }
    }

    public function participants()
    {
        // Ambil semua transaksi event yang memiliki fee
        $eventTransactions = EventTransaction::whereNotNull('fee_id')
            ->with('fee', 'participants') // Mengambil relasi fee dan participants
            ->get();

        foreach ($eventTransactions as $record) {
            // Hitung jumlah peserta pada setiap transaksi
            $participantCount = $record->participants->count();

            if ($participantCount > 0) {
                // Ambil nilai fee total dari relasi fee
                $totalFee = $record->fee->value;

                // Hitung fee per peserta
                $feePerParticipant = $totalFee / $participantCount;

                // Update field fee untuk setiap participant
                foreach ($record->participants as $participant) {

                    $participant->update([
                        'fee_id' => $record->fee->id,
                        'fee' => $feePerParticipant,
                    ]);
                }
            }
        }
    }

    public function pgType()
    {
        $companies = Company::get();

        foreach ($companies as $company) {
            $event = Event::where('company_id', $company->id)->latest()->first();

            if ($event) { // Cek apakah $event tidak null sebelum mengakses propertinya
                $company->update([
                    'pg_type' => $event->pg_type,
                    'merchant' => $event->merchant,
                    'client_key' => $event->client_key,
                    'server_key' => $event->server_key,
                    'secret' => $event->secret,
                    'token' => $event->token,
                ]);
            }
        }
    }

    public function fees()
    {
        $eventTransactions = EventTransaction::whereNotNull('fee_id')->get();

        foreach ($eventTransactions as $eventTransaction) {
            $fee = Fee::find($eventTransaction->fee_id); // Ambil data fee berdasarkan fee_id

            if ($fee) {
                $calculatedFee = 0;

                if ($fee->type_value === 'percent') {
                    // Jika fee dalam bentuk persentase, hitung berdasarkan value transaksi
                    $calculatedFee = ($eventTransaction->amount * $fee->value) / 100;
                } elseif ($fee->type_value === 'nominal') {
                    // Jika fee dalam bentuk nominal, langsung gunakan type_value
                    $calculatedFee = $fee->value;
                }

                // Update fee pada eventTransaction
                $eventTransaction->update([
                    'total_fee' => $calculatedFee
                ]);
            }
        }
    }

    public function paidAt()
    {
        $transactions = Transaction::whereNull('paid_at')->where('status', 'paid')->whereNotNull('channel')->get();

        foreach ($transactions as $transaction) {
            $transaction->timestamps = false; // Nonaktifkan updated_at
            $transaction->update([
                'paid_at' => $transaction->created_at
            ]);
        }
    }

    public function paidAtFree()
    {
        $transactions = Transaction::whereNull('paid_at')->where('status', 'paid')->where('channel', 'free')->get();

        foreach ($transactions as $transaction) {
            $transaction->timestamps = false; // Nonaktifkan updated_at
            $transaction->update([
                'paid_at' => $transaction->created_at
            ]);
        }
    }

    public function orderSession()
    {
        $sessions = Session::whereNull('order')
            ->orderBy('created_at')
            ->get();

        $order = 1;
        foreach ($sessions as $session) {
            $session->update([
                'order' => $order++
            ]);
        }
    }

    public function orderClasses()
    {
        $classes = Classes::whereNull('order')
            ->orderBy('created_at')
            ->get();

        $order = 1;
        foreach ($classes as $class) {
            $class->update([
                'order' => $order++
            ]);
        }
    }
}
