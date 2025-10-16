<?php

namespace Database\Seeders\Permission;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionSessionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'get session', 'group' => 'event session'],
            ['name' => 'index session', 'group' => 'event session'],
            ['name' => 'create session', 'group' => 'event session'],
            ['name' => 'update session', 'group' => 'event session'],
            ['name' => 'delete session', 'group' => 'event session'],
            ['name' => 'update session status', 'group' => 'event session'],
            ['name' => 'delete session promotion', 'group' => 'event session'],
            ['name' => 'create or update session promotion', 'group' => 'event session'],

            ['name' => 'get session user', 'group' => 'event session'],
            ['name' => 'index session user', 'group' => 'event session'],
            ['name' => 'create session user', 'group' => 'event session'],
            ['name' => 'update session user', 'group' => 'event session'],
            ['name' => 'delete session user', 'group' => 'event session'],
            ['name' => 'update session status user', 'group' => 'event session'],
            ['name' => 'delete session promotion user', 'group' => 'event session'],
            ['name' => 'create or update session promotion user', 'group' => 'event session'],

            ['name' => 'get session company', 'group' => 'event session'],
            ['name' => 'index session company', 'group' => 'event session'],
            ['name' => 'create session company', 'group' => 'event session'],
            ['name' => 'update session company', 'group' => 'event session'],
            ['name' => 'delete session company', 'group' => 'event session'],
            ['name' => 'update session status company', 'group' => 'event session'],
            ['name' => 'delete session promotion company', 'group' => 'event session'],
            ['name' => 'create or update session promotion company', 'group' => 'event session'],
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
