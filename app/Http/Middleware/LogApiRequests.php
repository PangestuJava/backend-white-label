<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LogApiRequests
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        try {
            // Proceed with the next middleware/request handler
            $response = $next($request);

            // Handle logging based on the response type
            if ($response instanceof BinaryFileResponse) {
                // Log file download responses differently
                Log::info('File Download Response', [
                    'url' => $request->fullUrl(),
                    'method' => $request->method(),
                    'status' => $response->headers->get('X-Sendfile'),
                ]);
            } elseif ($response instanceof StreamedResponse) {
                // Log streamed responses (like SSE) differently
                Log::info('API Streamed Response', [
                    'url' => $request->fullUrl(),
                    'method' => $request->method(),
                    'status' => $response->getStatusCode(),
                    'content_type' => $response->headers->get('Content-Type'),
                    'type' => 'streamed_response'
                ]);
            } else {
                // Log the standard responses
                $status = $response->getStatusCode();

                if ($status >= 400 && $status <= 499) {
                    // Log client error response details
                    Log::warning('API Client Error Response', [
                        'url' => $request->fullUrl(),
                        'method' => $request->method(),
                        'status' => $status,
                        'response' => $response->getContent()
                    ]);
                } elseif ($status >= 500) {
                    // Log server error response details
                    Log::error('API Server Error Response', [
                        'url' => $request->fullUrl(),
                        'method' => $request->method(),
                        'status' => $status,
                        'response' => $response->getContent()
                    ]);
                } else {
                    // Log request details
                    Log::info('API Request', [
                        'url' => $request->fullUrl(),
                        'method' => $request->method(),
                        'ip' => $request->ip(),
                        'input' => $request->all()
                    ]);

                    // Log successful response details
                    Log::info('API Response', [
                        'url' => $request->fullUrl(),
                        'method' => $request->method(),
                        'status' => $status,
                        'response' => $response->getContent()
                    ]);
                }
            }

            return $response;
        } catch (Exception $e) {
            // Log error details
            Log::error('API Error', [
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'ip' => $request->ip(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Re-throw the exception to be handled by the exception handler
            throw $e;
        }
    }
}
