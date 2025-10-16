<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\SocialAccount;
use App\Services\BaseService;
use App\Traits\HasSocialiteTrait;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

/**
 * Class SocialiteService.
 */
class SocialiteService
{
    use HasSocialiteTrait;

    public function redirectToProvider($provider)
    {
        return $this->redirectToProvider($provider);
    }

    public function handleProviderCallback($provider)
    {
        return $this->handleProviderCallback($provider);
    }
}
