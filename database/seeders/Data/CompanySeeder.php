<?php

namespace Database\Seeders\Data;

use App\Models\User;
use Ramsey\Uuid\Uuid;
use App\Models\Company;
use Faker\Factory as Faker;
use App\Models\BusinessType;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $uuid = Uuid::uuid4()->toString();
        $faker = Faker::create();

        $userIds = User::where('id', '>', 1)->pluck('id')->toArray();
        $businessTypeIds = BusinessType::pluck('id')->toArray();

        for ($i = 0; $i <= 3; $i++) {
            Company::firstOrCreate([
                'name' => 'company' . ' ' . $i,
            ], [
                'uuid' => $uuid,
                'user_id' => $faker->randomElement($userIds),
                'business_type_id' => $faker->randomElement($businessTypeIds),
                'pic' => $faker->name,
                'pic_contact' => $faker->phoneNumber,
                'country' => $faker->country,
                'province' => $faker->state,
                'city' => $faker->city,
                'address' => $faker->address,
                'postal_code' => $faker->postcode,
                'approval' => 'approve',
                'is_active' => true,
                'is_fee_by_ticket' => true,
            ]);
        }
    }
}
