<?php

namespace Database\Seeders\Data;

use App\Models\Classes;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClassesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($eventId = 1; $eventId <= 20; $eventId++) {
            Classes::firstOrCreate([
                'event_id' => $eventId,
                'name' => 'VIP',
            ], [
                'hexa' => '#ffffff'
            ]);

            Classes::firstOrCreate([
                'event_id' => $eventId,
                'name' => 'All Day Pass',
            ], [
                'hexa' => '#ffffff'
            ]);

            Classes::firstOrCreate([
                'event_id' => $eventId,
                'name' => 'Reguler',
            ], [
                'hexa' => '#ffffff'
            ]);
        }
    }
}
