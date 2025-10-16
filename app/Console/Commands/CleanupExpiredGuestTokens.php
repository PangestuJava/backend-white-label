<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\GuestPersonalToken;

class CleanupExpiredGuestTokens extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'guest-tokens:cleanup {--force : Force cleanup without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cleanup expired guest personal tokens from database and cache';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting cleanup of expired guest tokens...');

        // Get count of expired tokens
        $expiredCount = GuestPersonalToken::expired()->count();

        if ($expiredCount === 0) {
            $this->info('No expired tokens found.');
            return Command::SUCCESS;
        }

        $this->info("Found {$expiredCount} expired tokens.");

        // Ask for confirmation unless forced
        if (!$this->option('force')) {
            if (!$this->confirm("Do you want to delete {$expiredCount} expired guest tokens?")) {
                $this->info('Cleanup cancelled.');
                return Command::SUCCESS;
            }
        }

        // Perform cleanup
        $deletedCount = GuestPersonalToken::cleanupExpired();

        $this->info("Successfully deleted {$deletedCount} expired guest tokens.");
        $this->info('Cleanup completed!');

        return Command::SUCCESS;
    }
}
