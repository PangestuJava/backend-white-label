<?php

namespace Database\Seeders\Data;

use App\Models\Unit;
use App\Models\User;
use App\Models\Brand;
use Ramsey\Uuid\Uuid;
use Faker\Factory as Faker;
use App\Models\BusinessType;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $userId = User::pluck('id')->toArray();
        $brandId = Brand::pluck('id')->toArray();
        $businessTypeIds = BusinessType::pluck('id')->toArray();
        $uuid = Uuid::uuid4()->toString();

        for ($i = 0; $i < 10; $i++) {
            $name = $faker->company;
            Unit::firstOrCreate([
                'name' => $name,
                'brand_id' => $faker->randomElement($brandId),
            ], [
                'uuid' => $uuid,
                'user_id' => $faker->randomElement($userId),
                'business_type_id' => $faker->randomElement($businessTypeIds),
                'description' => $faker->text(250),
                'pic' => $faker->name,
                'pic_contact' => $faker->phoneNumber,
                'country' => $faker->country,
                'province' => $faker->state,
                'city' => $faker->city,
                'address' => $faker->address,
                'postal_code' => $faker->postcode,
            ]);
        }
    }
}
