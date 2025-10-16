<?php

namespace Database\Seeders\Data;

use App\Models\User;
use Ramsey\Uuid\Uuid;
use App\Models\Profession;
use App\Models\UserDetail;
use App\Models\UserPassword;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $uuid = Uuid::uuid4()->toString();

        $admin = User::firstOrCreate([
            'email' => 'ittampan.it@gmail.com',
            'username' => 'ittampan',
        ], [
            'uuid' => $uuid,
            'is_admin' => 1,
            'is_company' => 0,
            'email_verified_at' => now()
        ]);

        UserDetail::firstOrCreate([
            'user_id' => $admin->id,
        ], [
            'first_name' => 'IT',
            'last_name' => 'Tampan',
            'phone' => '6281234567890',
            'gender' => 'male',
            'birth_date' => now()->subYears(20),
            'image' => 'https://ui-avatars.com/api/?background=random&name=IT+Tampan'
        ]);

        UserPassword::firstOrCreate(
            ['user_id' => $admin->id],
            ['password' => bcrypt('ittampan')]
        );

        for ($i = 1; $i <= 3; $i++) {
            $admin = User::firstOrCreate([
                'email' => 'user' . $i . '.it@gmail.com',
                'username' => 'user' . $i,
            ], [
                'uuid' => $uuid,
                'is_admin' => 1,
                'is_company' => 0,
                'email_verified_at' => now()
            ]);

            UserDetail::firstOrCreate([
                'user_id' => $admin->id,
            ], [
                'first_name' => fake()->firstName(),
                'last_name' => fake()->lastName(),
                'phone' => fake()->phoneNumber(),
                'country' => fake()->country(),
                'gender' => 'male',
                'birth_date' => now()->subYears(20),
                'image' => 'https://ui-avatars.com/api/?background=random&name=IT+Tampan'
            ]);

            UserPassword::firstOrCreate(
                ['user_id' => $admin->id],
                ['password' => bcrypt('password')]
            );
        }
    }
}
