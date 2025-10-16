<?php

namespace App\Mail;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use App\Models\TourParticipant;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;

class TourPayment extends Mailable
{
    use Queueable, SerializesModels;

    public $tourParticipant;

    /**
     * Create a new message instance.
     */
    public function __construct(TourParticipant $tourParticipant)
    {
        $this->tourParticipant = $tourParticipant;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Tour ' . $this->tourParticipant->tour->name . ' - ' . $this->tourParticipant->code,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $url = config('app.urlFrontEnd') . '/et/' . base64_encode($this->tourParticipant->tourTransaction->uuid . '/' . $this->tourParticipant->code) . '/share';

        return new Content(
            view: 'emails.tourPayment',
            with: [
                'name' => $this->tourParticipant->fullName,
                'email' => $this->tourParticipant->email,
                'code' => $this->tourParticipant->code,
                'tour' => $this->tourParticipant->tour->name,
                'ticketTour' => $this->tourParticipant->ticketTour->name,
                'date' => $this->tourParticipant->ticketTour->date,
                'time' => Carbon::parse($this->tourParticipant->ticketTour->time)->format('H:i'),
                'due_time' => Carbon::parse($this->tourParticipant->ticketTour->due_time)->format('H:i'),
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
