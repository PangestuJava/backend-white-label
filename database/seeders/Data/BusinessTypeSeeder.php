<?php

namespace Database\Seeders\Data;

use App\Models\BusinessType;
use Illuminate\Database\Seeder;

class BusinessTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define the businessTypes
        $businessTypes = [
            'Restaurant',
            'Hotel',
            'SPA',
            'Event Organizer',
            'Tour Organizer',
        ];

        foreach ($businessTypes as $businessType) {
            BusinessType::firstOrCreate(['name' => $businessType]);
        }
    }
}
