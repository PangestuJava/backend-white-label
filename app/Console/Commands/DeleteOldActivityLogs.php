<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DeleteOldActivityLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'delete:old-activity-logs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete activity logs older than 6 months';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $threeMonthsAgo = Carbon::now()->subMonths(3);

        $deleted = DB::table('activity_log')
            ->where('created_at', '<', $threeMonthsAgo)
            ->delete();

        $this->info("Deleted $deleted activity logs older than 3 months.");
    }
}
