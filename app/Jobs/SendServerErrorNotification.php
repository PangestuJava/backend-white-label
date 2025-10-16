<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Mail\ServerErrorNotification;

class SendServerErrorNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 3;

    /**
     * The number of seconds to wait before retrying the job.
     *
     * @var int
     */
    public $backoff = 60;

    /**
     * The maximum number of unhandled exceptions to allow before failing.
     *
     * @var int
     */
    public $maxExceptions = 3;

    /**
     * Delete the job if its models no longer exist.
     *
     * @var bool
     */
    public $deleteWhenMissingModels = true;

    protected string $recipientEmail;
    protected array $exceptionData;
    protected int $statusCode;
    protected array $requestData;

    /**
     * Create a new job instance.
     *
     * @param string $recipientEmail
     * @param array $exceptionData
     * @param int $statusCode
     * @param array $requestData
     */
    public function __construct(
        string $recipientEmail,
        array $exceptionData,
        int $statusCode,
        array $requestData
    ) {
        $this->recipientEmail = $recipientEmail;
        $this->exceptionData = $exceptionData;
        $this->statusCode = $statusCode;
        $this->requestData = $requestData;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(): void
    {
        try {
            // Create a mock exception object for the mailable
            $exception = $this->createExceptionFromData($this->exceptionData);

            // Send the email
            Mail::to($this->recipientEmail)
                ->send(new ServerErrorNotification($exception, $this->statusCode, $this->requestData));

            Log::info('Server error notification email sent', [
                'recipient' => $this->recipientEmail,
                'status_code' => $this->statusCode,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send server error notification email', [
                'recipient' => $this->recipientEmail,
                'error' => $e->getMessage(),
            ]);

            // Re-throw to trigger retry
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     *
     * @param \Throwable $exception
     * @return void
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('Server error notification job failed after max attempts', [
            'recipient' => $this->recipientEmail,
            'status_code' => $this->statusCode,
            'error' => $exception->getMessage(),
            'exception_data' => $this->exceptionData,
        ]);
    }

    /**
     * Create a throwable instance from serialized data
     *
     * @param array $data
     * @return \Throwable
     */
    protected function createExceptionFromData(array $data): \Throwable
    {
        // Create a generic exception with the serialized data
        $exception = new class($data['message'] ?? 'Unknown error', $data['code'] ?? 0) extends \Exception {
            private array $data;

            public function __construct(string $message = "", int $code = 0)
            {
                parent::__construct($message, $code);
            }

            public function setData(array $data): void
            {
                $this->data = $data;
            }

            public function getData(): array
            {
                return $this->data ?? [];
            }

            public function getOriginalClass(): string
            {
                return $this->data['class'] ?? get_class($this);
            }

            public function getOriginalFile(): string
            {
                return $this->data['file'] ?? $this->getFile();
            }

            public function getOriginalLine(): int
            {
                return $this->data['line'] ?? $this->getLine();
            }

            public function getOriginalTrace(): string
            {
                return $this->data['trace'] ?? $this->getTraceAsString();
            }
        };

        $exception->setData($data);

        return $exception;
    }
}
