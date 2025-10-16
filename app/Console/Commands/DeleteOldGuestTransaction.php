<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Participant;
use Illuminate\Console\Command;
use App\Models\EventTransaction;

class DeleteOldGuestTransaction extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'delete:old-guest-transactions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete participants and event transactions with guest_token and is_checkout false 3 months after the events due date';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dateThreshold = Carbon::now()->subMonths(3);

        $participants = Participant::whereHas('event', function ($query) use ($dateThreshold) {
            $query->withTrashed()
                ->where('due_date', '<=', $dateThreshold);
        })
            ->whereNotNull('guest_token')
            ->where('is_checkout', false)
            ->get();

        foreach ($participants as $participant) {
            $participant->delete();
        }

        $eventTransactions = EventTransaction::whereHas('event', function ($query) use ($dateThreshold) {
            $query->withTrashed()
                ->where('due_date', '<=', $dateThreshold);
        })
            ->whereNotNull('guest_token')
            ->where('is_checkout', false)
            ->get();

        foreach ($eventTransactions as $eventTransaction) {
            $eventTransaction->delete();
        }

        $this->info('Old guest transactions deleted successfully.');
    }
}
