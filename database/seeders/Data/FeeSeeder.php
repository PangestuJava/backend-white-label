<?php

namespace Database\Seeders\Data;

use App\Models\Fee;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class FeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Generate 20 data for type 'event' with 'nominal'
        for ($i = 1; $i <= 20; $i++) {
            Fee::firstOrCreate([
                'name' => "Event Fee Nominal $i",
                'type' => 'event',
            ], [
                'type_value' => 'nominal',
                'value' => rand(50000, 200000),
                'is_default' => $i === 1 ? 1 : 0, // Set the first one as default
            ]);
        }

        // Add some 'tour' data with 'nominal' and 'percent'
        for ($i = 1; $i <= 10; $i++) {
            Fee::firstOrCreate([
                'name' => "Tour Fee " . ($i % 2 === 0 ? "Nominal" : "Percent") . " $i",
                'type' => 'tour',
            ], [
                'type_value' => $i % 2 === 0 ? 'nominal' : 'percent',
                'value' => $i % 2 === 0 ? rand(100000, 500000) : rand(1, 15), // Nominal or percent value
                'is_default' => $i === 1 ? 1 : 0,
            ]);
        }
    }
}
