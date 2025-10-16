<?php

namespace App\Mail;

use App\Models\Withdraw;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WithdrawRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $withdraw;

    /**
     * Create a new message instance.
     */
    public function __construct(Withdraw $withdraw)
    {
        $this->withdraw = $withdraw;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Withdraw ' . $this->withdraw->company->name . ' - ' . $this->withdraw->created_at->format('M d, Y'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.withdrawRequestMail',
            with: [
                'company' => $this->withdraw->company->name,
                'pic_contact' => $this->withdraw->company->pic_contact,
                'amount' => $this->withdraw->amount,
                'method' => $this->withdraw->method,
                'date' => $this->withdraw->created_at->format('M d, Y'),
                'notes' => $this->withdraw->notes,
                'bank_name' => $this->withdraw->bank_name,
                'bank_account_name' => $this->withdraw->bank_account_name,
                'bank_account_number' => $this->withdraw->bank_account_number,
            ],
        );
    }
}
