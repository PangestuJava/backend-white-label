<?php

namespace Database\Seeders\Data;

use Carbon\Carbon;
use App\Models\Tour;
use App\Models\Brand;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TourSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil semua data brand beserta relasi company
        $brands = Brand::with('company', 'tours')->get();

        // Loop setiap brand dan masukkan data ke dalam tabel tours
        foreach ($brands as $brand) {
            DB::table('tours')->insert([
                [
                    'uuid' => Str::uuid(),
                    'company_id' => $brand->company_id ?? null, // Mengambil company_id dari relasi brand
                    'brand_id' => $brand->id,
                    'merchant' => 'Merchant 1', // Sesuaikan jika ada nilai default
                    'client_key' => 'client_key_1', // Sesuaikan jika ada nilai default
                    'server_key' => 'server_key_1', // Sesuaikan jika ada nilai default
                    'slug' => 'amazing-bali-tour-' . $brand->id,
                    'name' => 'Amazing Bali Tour ' . $brand->id,
                    'contact' => '+6281234567890',
                    'description' => 'Enjoy the beautiful scenery and culture of Bali with our expert tour guides.',
                    'country' => 'Indonesia',
                    'city' => 'Bali',
                    'tax' => 10,
                    'active_period' => 30,
                    'available_days' => json_encode(['Monday', 'Wednesday', 'Friday']),
                    'booking_minimum' => 2,
                    'day_duration' => 5,
                    'hour_duration' => 0,
                    'url_maps' => 'https://maps.google.com/example',
                    'detail_meeting_point' => 'Meet at Bali Airport Terminal 1 at 9:00 AM.',
                    'is_identity' => true,
                    'is_birth_date' => true,
                    'is_gender' => true,
                    'is_active' => true,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ],
                [
                    'uuid' => Str::uuid(),
                    'company_id' => $brand->company_id ?? null,
                    'brand_id' => $brand->id,
                    'merchant' => 'Merchant 2',
                    'client_key' => 'client_key_2',
                    'server_key' => 'server_key_2',
                    'slug' => 'wonderful-lombok-tour-' . $brand->id,
                    'name' => 'Wonderful Lombok Tour ' . $brand->id,
                    'contact' => '+6289876543210',
                    'description' => 'Explore the pristine beaches and mountains of Lombok with a 5-day adventure.',
                    'country' => 'Indonesia',
                    'city' => 'Lombok',
                    'tax' => 5,
                    'active_period' => 15,
                    'available_days' => json_encode(['Tuesday', 'Thursday']),
                    'booking_minimum' => 4,
                    'day_duration' => 5,
                    'hour_duration' => 0,
                    'url_maps' => 'https://maps.google.com/example-lombok',
                    'detail_meeting_point' => 'Meet at Lombok International Airport at 10:00 AM.',
                    'is_identity' => true,
                    'is_birth_date' => false,
                    'is_gender' => false,
                    'is_active' => true,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ],
                [
                    'uuid' => Str::uuid(),
                    'company_id' => $brand->company_id ?? null,
                    'brand_id' => $brand->id ?? null,
                    'merchant' => 'Merchant 3',
                    'client_key' => 'client_key_3',
                    'server_key' => 'server_key_3',
                    'slug' => 'jakarta-city-tour-' . $brand->id,
                    'name' => 'Jakarta City Tour ' . $brand->id,
                    'contact' => '+6287654321098',
                    'description' => 'Discover the hustle and bustle of Indonesia’s capital city with a full-day tour.',
                    'country' => 'Indonesia',
                    'city' => 'Jakarta',
                    'tax' => null,
                    'active_period' => 10,
                    'available_days' => json_encode(['Saturday', 'Sunday']),
                    'booking_minimum' => 1,
                    'day_duration' => 1,
                    'hour_duration' => 8,
                    'url_maps' => 'https://maps.google.com/jakarta-tour',
                    'detail_meeting_point' => 'Meet at Monas (National Monument) entrance at 8:00 AM.',
                    'is_identity' => false,
                    'is_birth_date' => false,
                    'is_gender' => false,
                    'is_active' => true,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ],
                // Anda bisa menambahkan lebih banyak data tur di sini jika diperlukan
            ]);
        }
    }
}
