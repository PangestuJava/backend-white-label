<?php

namespace Database\Seeders\Permission;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PermissionUnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'get unit', 'group' => 'unit'],
            ['name' => 'index unit', 'group' => 'unit'],
            ['name' => 'create unit', 'group' => 'unit'],
            ['name' => 'update unit', 'group' => 'unit'],
            ['name' => 'delete unit', 'group' => 'unit'],

            ['name' => 'get unit user', 'group' => 'unit'],
            ['name' => 'index unit user', 'group' => 'unit'],
            ['name' => 'create unit user', 'group' => 'unit'],
            ['name' => 'update unit user', 'group' => 'unit'],
            ['name' => 'delete unit user', 'group' => 'unit'],

            ['name' => 'get unit company', 'group' => 'unit'],
            ['name' => 'index unit company', 'group' => 'unit'],
            ['name' => 'create unit company', 'group' => 'unit'],
            ['name' => 'update unit company', 'group' => 'unit'],
            ['name' => 'delete unit company', 'group' => 'unit'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission['name']], $permission);
        }

        $role_it = Role::where('name', 'Masters')->first();

        $role_it->givePermissionTo(array_column($permissions, 'name'));

        $it = User::findOrFail(1);
        $it->assignRole('Masters');
    }
}
