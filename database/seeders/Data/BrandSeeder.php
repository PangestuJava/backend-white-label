<?php

namespace Database\Seeders\Data;

use App\Models\Brand;
use App\Models\Company;
use Ramsey\Uuid\Uuid;
use Faker\Factory as Faker;
use App\Models\BusinessType;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $companyIds = Company::pluck('id')->toArray();
        $businessTypeIds = BusinessType::pluck('id')->toArray();
        $uuid = Uuid::uuid4()->toString();

        foreach ($companyIds as $companyId) {
            $name = $faker->company;
            Brand::firstOrCreate([
                'name' => $name,
                'company_id' => $companyId,
            ], [
                'uuid' => $uuid,
                'user_id' => 1,
                'business_type_id' => $faker->randomElement($businessTypeIds),
                'total_employee' => $faker->numberBetween(1, 4),
                'contact' => $faker->phoneNumber,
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
