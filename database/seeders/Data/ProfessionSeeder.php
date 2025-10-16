<?php

namespace Database\Seeders\Data;

use App\Models\Profession;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProfessionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 3; $i++) {
            $professions[] = Profession::firstOrCreate([
                'name' => 'Profession ' . $i,
            ]);
        }
    }
}
