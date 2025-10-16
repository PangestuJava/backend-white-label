<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Support\Str;
use App\Models\SocialAccount;
use App\Http\Controllers\Controller;
use App\Models\UserDetail;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    public function findOrCreateUser($socialUser, $provider)
    {
        $socialAccount = SocialAccount::where('provider_id', $socialUser->getId())
                                        ->where('provider_name', $provider)
                                        ->first();

        if ($socialAccount) {
            return $socialAccount->user;
        } else {
            $user = User::where('email', $socialUser->getEmail())->first();

            if (! $user) {
                $user = User::create([
                    'email' => $socialUser->getEmail(),
                    'username' => $socialUser->getName(),
                ]);
            }

            $socialAccount = new SocialAccount([
                'provider_id' => $socialUser->getId(),
                'provider_name' => $provider,
                'provider_token' => $socialUser->token,
            ]);

            UserDetail::create([
                'user_id' => $user->id,
                'profession_id' => 1, // discuss immediately with team IT Jakarta and Yogya
                'first_name' => $socialUser->getName(),
            ]);

            $user->socialAccounts()->save($socialAccount);

            return $user;
        }
    }

    public function redirectToProvider($provider)
    {
        return Socialite::driver($provider)->stateless()->redirect()->getTargetUrl();
    }

    public function handlerProviderCallback(Request $request, $provider)
    {
        try {
            $user = Socialite::driver($provider)->stateless()->user();
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Failed to authenticate with ' . ucfirst($provider) . '. Please try again later.'
            ], 500);
        }

        $authUser = $this->findOrCreateUser($user, $provider);

        if (!$authUser) {
            return response()->json([
                'message' => 'User authentication failed.'
            ], 500);
        }

        $authUser->load('socialAccounts');

        $token = $authUser->createToken('User Login')->plainTextToken;

        return response()->json([
            'message' => 'Logged in successfully with ' . ucfirst($provider),
            'user' => $authUser,
            'access_token' => $token
        ], 200);
    }
}
