<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;

class GuestPersonalToken extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'token',
        'name',
        'abilities',
        'last_used_at',
        'expires_at',
        'revoked_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'abilities' => 'json',
        'last_used_at' => 'datetime',
        'expires_at' => 'datetime',
        'revoked_at' => 'datetime',
    ];

    /**
     * Token expiry duration in days
     */
    const EXPIRY_DAYS = 1;

    /**
     * Cache TTL in seconds (1 day)
     */
    const CACHE_TTL = 86400; // 1 day in seconds

    /**
     * Generate a new guest token
     */
    public static function generateToken(string $name = 'guest-token'): self
    {
        $token = bin2hex(random_bytes(32)); // 64 character token

        $guestToken = static::create([
            'token' => $token,
            'name' => $name,
            'abilities' => ['*'], // Full access for guest
            'expires_at' => now()->addDays(self::EXPIRY_DAYS),
            'last_used_at' => now(),
        ]);

        // Cache the token for quick access
        static::cacheToken($guestToken);

        return $guestToken;
    }

    /**
     * Find token by value with cache
     */
    public static function findToken(string $token): ?self
    {
        $cacheKey = "guest_token:{$token}";

        // Try cache first
        $cachedToken = Cache::get($cacheKey);
        if ($cachedToken) {
            return $cachedToken;
        }

        // Fallback to database
        $guestToken = static::where('token', $token)
            ->whereNull('revoked_at')
            ->where('expires_at', '>', now())
            ->first();

        if ($guestToken) {
            static::cacheToken($guestToken);
        }

        return $guestToken;
    }

    /**
     * Cache the token
     */
    protected static function cacheToken(self $token): void
    {
        $cacheKey = "guest_token:{$token->token}";
        $expiresIn = $token->expires_at->diffInSeconds(now());

        // Don't cache if already expired
        if ($expiresIn > 0) {
            Cache::put($cacheKey, $token, min($expiresIn, self::CACHE_TTL));
        }
    }

    /**
     * Update last used timestamp
     */
    public function updateLastUsed(): self
    {
        $this->update(['last_used_at' => now()]);

        // Update cache
        static::cacheToken($this);

        return $this;
    }

    /**
     * Revoke the token
     */
    public function revoke(): bool
    {
        $this->update(['revoked_at' => now()]);

        // Remove from cache
        Cache::forget("guest_token:{$this->token}");

        return true;
    }

    /**
     * Check if token is valid
     */
    public function isValid(): bool
    {
        return $this->revoked_at === null && $this->expires_at > now();
    }

    /**
     * Check if token is expired
     */
    public function isExpired(): bool
    {
        return $this->expires_at <= now();
    }

    /**
     * Check if token is revoked
     */
    public function isRevoked(): bool
    {
        return $this->revoked_at !== null;
    }

    /**
     * Scope for valid tokens
     */
    public function scopeValid(Builder $query): Builder
    {
        return $query->whereNull('revoked_at')
            ->where('expires_at', '>', now());
    }

    /**
     * Scope for expired tokens
     */
    public function scopeExpired(Builder $query): Builder
    {
        return $query->where('expires_at', '<=', now());
    }

    /**
     * Clean up expired tokens
     */
    public static function cleanupExpired(): int
    {
        $expiredTokens = static::expired()->get();

        // Remove from cache
        foreach ($expiredTokens as $token) {
            Cache::forget("guest_token:{$token->token}");
        }

        // Delete from database
        return static::expired()->delete();
    }

    /**
     * Get token abilities
     */
    public function getAbilities(): array
    {
        return $this->abilities ?? [];
    }

    /**
     * Check if token has ability
     */
    public function hasAbility(string $ability): bool
    {
        $abilities = $this->getAbilities();

        return in_array('*', $abilities) || in_array($ability, $abilities);
    }

    /**
     * Get the token's plain text value (for responses)
     */
    public function getPlainTextToken(): string
    {
        return $this->token;
    }
}
