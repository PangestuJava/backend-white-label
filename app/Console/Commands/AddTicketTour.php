<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Tour;
use App\Models\TicketTour;
use Illuminate\Console\Command;
use App\Models\TicketTourHasQuota;
use Illuminate\Support\Facades\DB;

class AddTicketTour extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'add:ticket-tour';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'add daily ticket tour';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            DB::beginTransaction();

            $today = Carbon::now();

            TicketTourHasQuota::where('date', '<', $today->toDateString())->delete();
            $this->info("Deleted expired quota entries.");

            $tours = Tour::where('is_active', true)->get();

            foreach ($tours as $tour) {
                $ticketTours = TicketTour::where('tour_id', $tour->id)->where('is_active', true)->get();
                $availableDays = json_decode($tour->available_days, true);
                $activePeriod = $tour->active_period;

                foreach ($ticketTours as $ticketTour) {
                    $startDate = Carbon::now()->addDays($tour->booking_minimum)->copy();

                    // Ambil tanggal yang sudah ada di database untuk tour dan ticket tour ini
                    $existingQuotaDates = TicketTourHasQuota::where('tour_id', $tour->id)
                        ->where('ticket_tour_id', $ticketTour->id)
                        ->pluck('date')
                        ->toArray();

                    // Iterasi sesuai dengan activePeriod
                    for ($i = 0; $i <= $activePeriod; $i++) {
                        $currentDate = $startDate->copy()->addDays($i);

                        // Tambahkan hanya jika:
                        // 1. Tanggal sesuai available_days
                        // 2. Tanggal belum ada dalam database
                        if (
                            in_array($currentDate->format('l'), $availableDays) &&
                            !in_array($currentDate->toDateString(), $existingQuotaDates)
                        ) {
                            TicketTourHasQuota::create([
                                'tour_id' => $tour->id,
                                'ticket_tour_id' => $ticketTour->id,
                                'quota_domestic' => $ticketTour->quota_domestic,
                                'quota_foreigner' => $ticketTour->quota_foreigner,
                                'price_domestic' => $ticketTour->price_domestic,
                                'price_foreigner' => $ticketTour->price_foreigner,
                                'date' => $currentDate->toDateString(),
                            ]);

                            $this->info("Ticket for tour {$tour->name} added for date {$currentDate->toDateString()}.");
                        }
                    }
                }
            }

            DB::commit();
            $this->info('Daily ticket addition process is complete.');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('Error: ' . $e->getMessage());
        }
    }
}
