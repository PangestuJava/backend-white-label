<?php

namespace Database\Seeders\Data;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['name' => 'Master'],
            ['name' => 'Admin'],
            ['name' => 'User'],
            ['name' => 'Company'],
            ['name' => 'Owner'],
            ['name' => 'Management Event'],
            ['name' => 'Management Event User'],
            ['name' => 'Management Event Company'],
        ];

        foreach ($roles as $data) {
            Role::firstOrCreate(['name' => $data['name'], 'guard_name' => 'web']);
        }
    }
}
