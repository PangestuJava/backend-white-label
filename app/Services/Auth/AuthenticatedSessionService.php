<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Traits\Http\HasHttpResponse;
use Laravel\Sanctum\PersonalAccessToken;

/**
 * Class AuthenticatedSessionService.
 */
class AuthenticatedSessionService
{
    use HasHttpResponse;

    protected $personalAccessToken;

    public function __construct(PersonalAccessToken $personalAccessToken)
    {
        $this->personalAccessToken = $personalAccessToken;
    }

    /**
     * Handle the authentication logic.
     *
     * @param mixed $data
     * @return User
     *
     */
    public function store(mixed $data)
    {
        $data->authenticate();

        $user = $data->user();

        $isRemember = $data->boolean('remember');

        $accessTokenExpiry = $isRemember ? now()->addDays(7) : now()->addHours(1);
        $refreshTokenExpiry = $isRemember ? now()->addDays(14) : now()->addHours(2);

        $tokenResult = $user->createToken('web-api-token', ['*'], $accessTokenExpiry);
        $accessTokenId = $tokenResult->accessToken->id;

        $refreshToken = Str::random(64);

        $this->personalAccessToken->where('id', $accessTokenId)->update([
            'is_remember' => $isRemember
        ]);

        DB::table('personal_refresh_tokens')->insert([
            'user_id' => $user->id,
            'personal_access_token_id' => $accessTokenId,
            'token' => hash('sha256', $refreshToken),
            'expires_at' => $refreshTokenExpiry,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $user->token = $tokenResult;
        $user->refreshToken = $refreshToken;
        $user->is_remember = $isRemember;

        return $user;
    }

    /**
     * Refresh the access token using the refresh token.
     *
     * @param array $data
     * @return User
     *
     */
    public function refresh(array $data)
    {
        $hashed = hash('sha256', $data['refresh-token']);
        $stored = DB::table('personal_refresh_tokens')
            ->join('users', 'personal_refresh_tokens.user_id', '=', 'users.id')
            ->join('personal_access_tokens', 'personal_refresh_tokens.personal_access_token_id', '=', 'personal_access_tokens.id')
            ->where('personal_refresh_tokens.token', $hashed)
            ->whereNull('personal_refresh_tokens.revoked_at')
            ->select(
                'personal_refresh_tokens.expires_at',
                'personal_refresh_tokens.id as refresh_token_id',
                'personal_access_tokens.id as personal_access_token_id',
                'personal_access_tokens.is_remember as remember',
                'users.id as user_id'
            )
            ->first();
        $this->handleErrorCondition(!$stored || strtotime($stored->expires_at) < time(), 'Invalid refresh token', 401);
        $user = User::find($stored->user_id);

        DB::table('personal_refresh_tokens')->where('id', $stored->refresh_token_id)->update([
            'revoked_at' => now()
        ]);

        $user['token'] = $user->createToken('web-api-token', ['*'],  $stored->remember ? now()->addDays(7) : now()->addHours(1));
        $user['refreshToken'] = Str::random(64);

        $this->personalAccessToken->where('id', $user['token']->accessToken->id)->update(['is_remember' => $stored->remember]);
        $this->personalAccessToken->where('id', $stored->personal_access_token_id)->delete();

        DB::table('personal_refresh_tokens')->insert([
            'user_id'    => $stored->user_id,
            'personal_access_token_id' => $user['token']->accessToken->id,
            'token'      => hash('sha256', $user['refreshToken']),
            'expires_at' => $stored->remember ? now()->addDays(14) : now()->addHours(2),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $user;
    }
}
