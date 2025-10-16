<?php

namespace App\Http\Controllers\Auth;

use App\Models\UserPassword;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\NewPasswordRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class NewPasswordController extends Controller
{
    /**
     * Handle an incoming new password request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(NewPasswordRequest $request): JsonResponse
    {
        $request->validated();

        // Here we will attempt to reset the user's password. If it is successful we
        // will update the password on an actual user model and persist it to the
        // database. Otherwise we will parse the error and return the response.
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) use ($request) {
                $userPasswords = UserPassword::where('user_id', $user->id)->get();

                foreach ($userPasswords as $userPassword) {
                    if (Hash::check($request->password, $userPassword->password)) {
                        throw ValidationException::withMessages([
                            'password' => ['The new password must be different from your previous passwords.'],
                        ]);
                    }
                }

                UserPassword::create([
                    'user_id' => $user->id,
                    'password' => Hash::make($request->password),
                ]);

                // Optionally trigger an event or do additional actions
                // event(new PasswordReset($user));
            }
        );

        if ($status != Password::PASSWORD_RESET) {
            throw ValidationException::withMessages([
                'email' => [__($status)],
            ]);
        }

        return response()->json(['status' => __($status)]);
    }
}
