<?php

namespace App\Mail;

use Throwable;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;

class ServerErrorNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $exception;
    public $statusCode;
    public $requestData;
    public $occurredAt;

    /**
     * Create a new message instance.
     */
    public function __construct(Throwable $exception, int $statusCode, array $requestData)
    {
        $this->exception = $exception;
        $this->statusCode = $statusCode;
        $this->requestData = $requestData;
        $this->occurredAt = now()->format('Y-m-d H:i:s');
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(config('mail.from.address'), config('mail.from.name')),
            subject: "[{$this->statusCode}] Server Error Alert - " . config('app.name'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.serverError',
            with: [
                'statusCode' => $this->statusCode,
                'exceptionClass' => $this->getExceptionClass(),
                'exceptionMessage' => $this->exception->getMessage(),
                'exceptionFile' => $this->getExceptionFile(),
                'exceptionLine' => $this->getExceptionLine(),
                'stackTrace' => $this->getStackTrace(),
                'requestData' => $this->requestData,
                'occurredAt' => $this->occurredAt,
            ],
        );
    }

    /**
     * Get exception class name (handle custom exception from job)
     *
     * @return string
     */
    private function getExceptionClass(): string
    {
        if (method_exists($this->exception, 'getOriginalClass')) {
            /** @var mixed $exception */
            $exception = $this->exception;
            return $exception->getOriginalClass();
        }

        return get_class($this->exception);
    }

    /**
     * Get exception file path (handle custom exception from job)
     *
     * @return string
     */
    private function getExceptionFile(): string
    {
        if (method_exists($this->exception, 'getOriginalFile')) {
            /** @var mixed $exception */
            $exception = $this->exception;
            return $exception->getOriginalFile();
        }

        return $this->exception->getFile();
    }

    /**
     * Get exception line number (handle custom exception from job)
     *
     * @return int
     */
    private function getExceptionLine(): int
    {
        if (method_exists($this->exception, 'getOriginalLine')) {
            /** @var mixed $exception */
            $exception = $this->exception;
            return $exception->getOriginalLine();
        }

        return $this->exception->getLine();
    }

    /**
     * Get exception stack trace (handle custom exception from job)
     *
     * @return string
     */
    private function getStackTrace(): string
    {
        if (method_exists($this->exception, 'getOriginalTrace')) {
            /** @var mixed $exception */
            $exception = $this->exception;
            return $exception->getOriginalTrace();
        }

        return $this->exception->getTraceAsString();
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
