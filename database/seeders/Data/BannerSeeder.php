<?php

namespace Database\Seeders\Data;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Banner::firstOrCreate([
            "title" => "Lorem Ipsum",
        ], [
            "description" => "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam",
            "image" => "public/uploads/banners/bg_landing.jpg"
        ]);
    }
}
