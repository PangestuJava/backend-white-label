<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RefreshTokenRequest;
use App\Services\Auth\AuthenticatedSessionService;
use App\Http\Resources\User\Index\UserAuthResource;
use App\Http\Resources\Auth\AuthenticatedSessionResource;

class AuthenticatedSessionController extends Controller
{
    protected $authenticatedSessionService;

    /**
     * Create a new controller instance.
     *
     * @param AuthenticatedSessionService $authenticatedSessionService
     */
    public function __construct(AuthenticatedSessionService $authenticatedSessionService)
    {
        $this->authenticatedSessionService = $authenticatedSessionService;
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): JsonResponse
    {
        $user = $this->authenticatedSessionService->store($request);

        return $this->authenticatedSessionService->success(new AuthenticatedSessionResource($user));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return $this->authenticatedSessionService->success();
    }

    /**
     * Check if the user is authenticated.
     */
    public function authCheck()
    {
        return $this->authenticatedSessionService->success(new UserAuthResource(Auth::user()));
    }

    /**
     * Refresh the access token using the refresh token.
     */
    public function refreshToken(RefreshTokenRequest $request)
    {
        $data = $request->validated();

        $user = $this->authenticatedSessionService->refresh($data);

        return $this->authenticatedSessionService->success(new AuthenticatedSessionResource($user));
    }
}
