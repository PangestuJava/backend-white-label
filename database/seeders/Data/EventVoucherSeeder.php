<?php

namespace Database\Seeders\Data;

use App\Models\Event;
use Faker\Factory as Faker;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EventVoucherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        // Ambil semua event
        $events = Event::all();

        // Contoh data tipe voucher
        $voucherTypes = ['nominal', 'percent'];

        // Untuk setiap event, buat beberapa voucher
        foreach ($events as $event) {
            for ($i = 0; $i < 2; $i++) { // Misalnya, buat 10 voucher untuk setiap event
                $type = $voucherTypes[array_rand($voucherTypes)];
                $value = ($type === 'percent') ? $faker->numberBetween(10, 50) : $faker->numberBetween(50000, 100000);
                $date = $faker->dateTimeBetween('-1 month', '+1 month');
                $due_date = $faker->dateTimeInInterval($date, '+30 days');

                DB::table('event_vouchers')->insert([
                    'uuid' => Str::uuid(),
                    'event_id' => $event->id,
                    'name' => $faker->word,
                    'type' => $type,
                    'code' => strtoupper($faker->bothify('??##??##')),
                    'value' => $value,
                    'quota' => $faker->numberBetween(50, 200),
                    'date' => $date,
                    'due_date' => $due_date,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
