<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\PersonalAccessToken;

class CleanExpiredTokens extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tokens:clean';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove expired refresh tokens from the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $deleted = DB::table('personal_refresh_tokens')
                ->where('expires_at', '<', now())
                ->whereNull('revoked_at')
                ->get();

            foreach ($deleted as $token) {
                PersonalAccessToken::where('id', $token->personal_access_token_id)->delete();
            }

            $this->info("Successfully removed {$deleted} expired tokens.");
        } catch (\Exception $e) {
            $this->error("Failed to remove expired tokens.");
        }
    }
}
