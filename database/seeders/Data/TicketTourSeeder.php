<?php

namespace Database\Seeders\Data;

use Carbon\Carbon;
use App\Models\Tour;
use App\Models\TicketTour;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use App\Models\TicketTourHasQuota;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TicketTourSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $tours = Tour::get();

        foreach ($tours as $tour) {
            $ticketTour = TicketTour::create([
                'tour_id' => $tour->id,
                'type' => $faker->randomElement(['single', 'multiple']),
                'name' => $faker->words(3, true),
                'quota_domestic' => $faker->numberBetween(10, 100),
                'quota_foreigner' => $faker->numberBetween(10, 100),
                'price_domestic' => $faker->numberBetween(100, 500) * 1000,
                'price_foreigner' => $faker->numberBetween(500, 1000) * 1000,
                'dp' => $faker->numberBetween(1, 100),
                'is_active' => true,
                'min_purchase' => $faker->numberBetween(1, 5),
                'max_purchase' => $faker->numberBetween(5, 20),
                'description' => $faker->paragraph(),
            ]);

            TicketTourHasQuota::create([
                'tour_id' => $ticketTour->tour_id,
                'ticket_tour_id' => $ticketTour->id,
                'quota_domestic' => $ticketTour->quota_domestic,
                'quota_foreigner' => $ticketTour->quota_foreigner,
                'price_domestic' => $ticketTour->price_domestic,
                'price_foreigner' => $ticketTour->price_foreigner,
                'date' => Carbon::now()->addDays(30)->toDateString(),
            ]);
        }
    }
}
