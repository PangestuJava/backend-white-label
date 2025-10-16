<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('add:ticket-tour')->everyThirtySeconds();
        $schedule->command('guest-tokens:cleanup --force')->everyThirtySeconds();
        $schedule->command('transactions:check-expired')->everyMinute();
        $schedule->command('delete:old-guest-transactions')->daily(); // dilakukan daily
        $schedule->command('delete:old-activity-logs')->daily();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
