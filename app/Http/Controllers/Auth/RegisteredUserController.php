<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Registered;
use App\Services\User\UserRegisteredService;
use App\Http\Resources\User\Index\UserRegistrationResource;
use App\Http\Requests\User\Store\StoreUserRegistrationRequest;

class RegisteredUserController extends Controller
{
    protected $userRegisteredService;

    public function __construct(UserRegisteredService $userRegisteredService)
    {
        $this->userRegisteredService = $userRegisteredService;
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(StoreUserRegistrationRequest $request): JsonResponse
    {
        $user = $this->userRegisteredService->registerUser($request->validated());

        event(new Registered($user));

        return $this->userRegisteredService->success(new UserRegistrationResource($user), 201, 'Registration Successfully');
    }
}
