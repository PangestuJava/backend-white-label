<?php

namespace Database\Seeders\Data;

use Ramsey\Uuid\Uuid;
use Faker\Factory as Faker;
use App\Models\CityDestination;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CityDestinationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $uuid = Uuid::uuid4()->toString();

        for ($i = 0; $i < 10; $i++) {
            $name = $faker->city;
            CityDestination::firstOrCreate([
                'name' => $name,
            ], [
                'uuid' => $uuid,
                'country' => $faker->country,
                'hexa' => $faker->hexColor,
                'description' => $faker->text,
                'image' => $faker->imageUrl(640, 480, 'city', true),
            ]);
        }
    }
}
