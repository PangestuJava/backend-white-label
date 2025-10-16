<?php

namespace Database\Seeders\Data;

use App\Models\Brand;
use App\Models\Event;
use Ramsey\Uuid\Uuid;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $brands = Brand::all();

        $professions = [true, false]; // Ubah menjadi boolean untuk is_internal

        foreach ($brands as $brand) {
            for ($i = 0; $i < 30; $i++) {
                $is_internal = $professions[array_rand($professions)];
                $date = $faker->dateTimeBetween('-1 month', '+3 month'); // Random date within +/- 1 month
                $due_date = $faker->dateTimeInInterval($date, '+30 days'); // Random due_date between $date and +30 days

                $country = $faker->randomElement(['Indonesia', 'Malaysia']);
                $city = ($country === 'Indonesia') ? $faker->randomElement(['Jakarta', 'Bandung', 'Surabaya']) : $faker->randomElement(['Kuala Lumpur', 'Penang', 'Johor Bahru']);

                $name = $faker->company;
                Event::firstOrCreate([
                    'name' => $name,
                    'brand_id' => $brand->id,
                ], [
                    'uuid' => Uuid::uuid4()->toString(),
                    'company_id' => $brand->company_id,
                    'description' => $faker->text(200),
                    'contact' => $faker->phoneNumber,
                    'name_maps' => $faker->name,
                    'url_maps' => $faker->url(),
                    'time' => $faker->time(),
                    'due_time' => $faker->time(),
                    'date' => $date,
                    'due_date' => $due_date,
                    'country' => $country,
                    'city' => $city,
                    'is_internal' => $is_internal, // Gunakan boolean di sini
                ]);
            }
        }
    }
}
