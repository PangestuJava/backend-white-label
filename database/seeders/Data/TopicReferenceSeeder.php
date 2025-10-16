<?php

namespace Database\Seeders\Data;

use App\Models\TopicReference;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TopicReferenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $TopicReference = [
            'Business',
            'Travel',
            'Trip',
        ];

        foreach ($TopicReference as $name) {
            TopicReference::firstOrCreate([
                "name" => $name,
            ]);
        }
    }
}
