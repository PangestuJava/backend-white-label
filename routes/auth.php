<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

Route::middleware('throttle:global')->group(function () {
    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::post('/reset-password', [NewPasswordController::class, 'store']);

    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store']);

    Route::post('/check/refresh', [AuthenticatedSessionController::class, 'refreshToken']);
});

Route::middleware(['auth:sanctum', 'throttle:global'])->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']);

    Route::get('/check', [AuthenticatedSessionController::class, 'authCheck']);

    Route::get('/auth/{provider}', [SocialiteController::class, 'redirectToProvider']);

    Route::get('/auth/{provider}/callback', [SocialiteController::class, 'handlerProviderCallback']);

    // Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
    //     ->middleware(['throttle:6,1']);

    // Route::get('/verify-email/{id}/{hash}', VerifyEmailController::class)
    //     ->middleware(['signed', 'throttle:6,1']);
});
