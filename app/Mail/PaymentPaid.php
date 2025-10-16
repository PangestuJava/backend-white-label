<?php

namespace App\Mail;

use Carbon\Carbon;
use App\Models\Participant;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;

class PaymentPaid extends Mailable
{
    use Queueable, SerializesModels;

    public $participant;

    /**
     * Create a new message instance.
     */
    public function __construct(Participant $participant)
    {
        $this->participant = $participant;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Event ' . $this->participant->event->name . ' - ' . $this->participant->code,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $url = config('app.urlFrontEnd') . '/et/' . base64_encode($this->participant->eventTransaction->uuid . '/' . $this->participant->code) . '/share';

        return new Content(
            view: 'emails.paymentPaid',
            with: [
                'name' => $this->participant->fullName,
                'email' => $this->participant->email,
                'code' => $this->participant->code,
                'event' => $this->participant->event->name,
                'session' => $this->participant->session->name,
                'date' => $this->participant->session->date,
                'time' => Carbon::parse($this->participant->session->time)->format('H:i'),
                'due_time' => Carbon::parse($this->participant->session->due_time)->format('H:i'),
                'url' => $url,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
