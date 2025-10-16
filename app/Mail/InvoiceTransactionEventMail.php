<?php

namespace App\Mail;

use App\Models\Participant;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use App\Models\EventTransaction;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;

class InvoiceTransactionEventMail extends Mailable
{
    use Queueable, SerializesModels;

    public $eventTransaction;

    /**
     * Create a new message instance.
     */
    public function __construct(EventTransaction $eventTransaction)
    {
        $this->eventTransaction = $eventTransaction;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Event Invoice - ' . $this->eventTransaction->transactions->status . ' (' . $this->eventTransaction->code_booking . ')',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $participants = $this->eventTransaction->participants->groupBy('session_id');

        $tickets = $participants->map(function ($group) {
            $firstParticipant = $group->first();

            $total = $group->sum('price');
            $voucher = $firstParticipant->voucher ?? 0;
            $promo = $firstParticipant->price_after_promo !== null ? round($firstParticipant->price_before_promo - $firstParticipant->price_after_promo) * $group->count() : null;

            return [
                'session' => $firstParticipant->session_name ?? '',
                'price' => round($firstParticipant->price_before_promo ?? 0),
                'quantity' => $group->count(),
                'promo' => $promo,
                'total' => round($total),
                'voucher' => $voucher > 0 ? [
                    'name' => $firstParticipant->voucher_name ?? '',
                    'nominal' => round($voucher * $group->count()),
                ] : null,
            ];
        })->filter()->values()->all();

        return new Content(
            view: 'emails.invoiceTransactionEventMail',
            with: [
                'name' => $this->eventTransaction->participants->first()?->fullName ?? 'Guest',
                'code_booking' => $this->eventTransaction->code_booking,
                'status' => $this->eventTransaction->transactions->status,
                'tickets' => $tickets,
                'totalAllTickets' => $this->eventTransaction->total_price - $this->eventTransaction->total_voucher,
                'total_price' => $this->eventTransaction->total,
                'tax' => $this->eventTransaction->participants->first()?->tax != 0 ? [
                    'value' => $this->eventTransaction->participants->first()?->tax,
                    'total' => $this->eventTransaction->total_tax,
                ] : null,
                'service_fee' => ($this->eventTransaction->is_mdr_customer ? round($this->eventTransaction->total_fee) : 0) + round($this->eventTransaction->total_pg),
                'url' => $this->eventTransaction->transactions->url,
            ],
        );
    }
}
