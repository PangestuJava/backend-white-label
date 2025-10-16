<?php

namespace Database\Seeders\Permission;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionEventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'get event', 'group' => 'event'],
            ['name' => 'index event', 'group' => 'event'],
            ['name' => 'create event', 'group' => 'event'],
            ['name' => 'update event', 'group' => 'event'],
            ['name' => 'delete event', 'group' => 'event'],
            ['name' => 'update event status', 'group' => 'event'],

            ['name' => 'get event user', 'group' => 'event'],
            ['name' => 'index event user', 'group' => 'event'],
            ['name' => 'create event user', 'group' => 'event'],
            ['name' => 'update event user', 'group' => 'event'],
            ['name' => 'delete event user', 'group' => 'event'],
            ['name' => 'update event status user', 'group' => 'event'],

            ['name' => 'get event company', 'group' => 'event'],
            ['name' => 'index event company', 'group' => 'event'],
            ['name' => 'create event company', 'group' => 'event'],
            ['name' => 'update event company', 'group' => 'event'],
            ['name' => 'delete event company', 'group' => 'event'],
            ['name' => 'update event status company', 'group' => 'event'],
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
