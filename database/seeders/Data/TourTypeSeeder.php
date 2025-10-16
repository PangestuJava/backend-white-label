<?php

namespace Database\Seeders\Data;

use App\Models\TourType;
use Ramsey\Uuid\Uuid;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TourTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $uuid = Uuid::uuid4()->toString();

        for ($i = 0; $i < 5; $i++) {
            TourType::firstOrCreate([
                'name' => 'Tour Type ' . $i,
            ], [
                'uuid' => $uuid,
            ]);
        }
    }
}
