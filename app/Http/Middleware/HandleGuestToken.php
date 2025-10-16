<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\GuestPersonalToken;

class HandleGuestToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is not authenticated
        if (!auth()->check()) {
            // Try to get guest token from various sources
            $tokenValue = $request->header('X-Guest-Token')
                ?? $request->input('guest_token')
                ?? $request->cookie('guest_token')
                ?? session()->get('guest_token');

            $guestToken = null;

            if ($tokenValue) {
                // Find existing valid token
                $guestToken = GuestPersonalToken::findToken($tokenValue);

                if ($guestToken && $guestToken->isValid()) {
                    // Update last used timestamp
                    $guestToken->updateLastUsed();
                } else {
                    // Token invalid/expired, generate new one
                    $guestToken = GuestPersonalToken::generateToken();
                }
            } else {
                // No token provided, generate new one
                $guestToken = GuestPersonalToken::generateToken();
            }

            $tokenValue = $guestToken->getPlainTextToken();

            // Store guest token in session and add to request
            session()->put('guest_token', $tokenValue);
            $request->merge(['guest_token' => $tokenValue]);

            // For API requests, add the token to response headers
            if ($request->expectsJson()) {
                $response = $next($request);
                $response->headers->set('X-Guest-Token', $tokenValue);
                return $response;
            }
        }

        return $next($request);
    }
}
