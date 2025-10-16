<?php

namespace Database\Seeders\Data;

use App\Models\Tour;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TourVoucherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tours = Tour::get();

        foreach ($tours as $tour) {
            DB::table('tour_vouchers')->insert([
                [
                    'uuid' => Str::uuid(),
                    'tour_id' => $tour->id, // Ganti dengan tour_id yang sesuai
                    'name' => 'Voucher Diskon 10%',
                    'type' => 'percent',
                    'code' => 'DISC10',
                    'value' => 10, // 10% diskon
                    'quota' => 100, // Misalkan kuota 100 voucher
                    'date' => now()->toDateString(),
                    'due_date' => now()->addMonth()->toDateString(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'uuid' => Str::uuid(),
                    'tour_id' => $tour->id, // Ganti dengan tour_id yang sesuai
                    'name' => 'Voucher Diskon 50 Ribu',
                    'type' => 'nominal',
                    'code' => 'DISC50K',
                    'value' => 50000, // Diskon Rp 50.000
                    'quota' => 50, // Misalkan kuota 50 voucher
                    'date' => now()->toDateString(),
                    'due_date' => now()->addMonth()->toDateString(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }
}
