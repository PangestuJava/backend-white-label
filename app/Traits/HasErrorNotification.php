<?php

namespace App\Traits;

use Throwable;
use Illuminate\Support\Facades\Log;
use App\Jobs\SendServerErrorNotification;

trait HasErrorNotification
{
    /**
     * Get IT team email addresses from environment
     *
     * @return array
     */
    protected function getITTeamEmails(): array
    {
        // Use config() for production compatibility (config cache safe)
        $emails = config('errorNotification.it_team_emails')
            ?: config('telescope.admin_emails', '');

        if (empty($emails)) {
            return [];
        }

        // Split by comma and trim whitespace
        return array_map('trim', explode(',', $emails));
    }

    /**
     * Check if error notification is enabled
     *
     * @return bool
     */
    protected function isNotificationEnabled(): bool
    {
        // Use config() for production compatibility (config cache safe)
        return (bool) config('errorNotification.error_notification_enabled', true);
    }

    /**
     * Send error notification to IT team via queue
     *
     * @param Throwable $exception
     * @param mixed $request
     * @param int $statusCode
     * @return void
     */
    protected function notifyITTeam(Throwable $exception, $request, int $statusCode): void
    {
        try {
            // Check if notification is enabled
            if (!$this->isNotificationEnabled()) {
                return;
            }

            // Only send notification for server errors (500+)
            if ($statusCode < 500) {
                return;
            }

            // Get IT team emails
            $itTeamEmails = $this->getITTeamEmails();

            if (empty($itTeamEmails)) {
                return;
            }

            // Prepare request data
            $requestData = $this->prepareRequestData($request);

            // Prepare exception data (serialize for queue)
            $exceptionData = [
                'class' => get_class($exception),
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTraceAsString(),
                'code' => $exception->getCode(),
            ];

            // Dispatch job to queue for each recipient
            foreach ($itTeamEmails as $email) {
                SendServerErrorNotification::dispatch($email, $exceptionData, $statusCode, $requestData);
            }
        } catch (\Exception $e) {
            Log::error('Failed to dispatch server error notification job', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'original_exception' => get_class($exception),
                'environment' => app()->environment(),
            ]);
        }
    }

    /**
     * Prepare request data for notification
     *
     * @param mixed $request
     * @return array
     */
    protected function prepareRequestData($request): array
    {
        return [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'user_id' => $request->user()?->id,
            'input' => $request->except(['password', 'password_confirmation', 'token', 'api_token', 'secret']),
        ];
    }
}
