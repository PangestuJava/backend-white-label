<?php

namespace Database\Seeders\Permission;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PermissionClassesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'get classes', 'group' => 'event class'],
            ['name' => 'index classes', 'group' => 'event class'],
            ['name' => 'create classes', 'group' => 'event class'],
            ['name' => 'update classes', 'group' => 'event class'],
            ['name' => 'delete classes', 'group' => 'event class'],

            ['name' => 'get classes user', 'group' => 'event class'],
            ['name' => 'index classes user', 'group' => 'event class'],
            ['name' => 'create classes user', 'group' => 'event class'],
            ['name' => 'update classes user', 'group' => 'event class'],
            ['name' => 'delete classes user', 'group' => 'event class'],

            ['name' => 'get classes company', 'group' => 'event class'],
            ['name' => 'index classes company', 'group' => 'event class'],
            ['name' => 'create classes company', 'group' => 'event class'],
            ['name' => 'update classes company', 'group' => 'event class'],
            ['name' => 'delete classes company', 'group' => 'event class'],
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
