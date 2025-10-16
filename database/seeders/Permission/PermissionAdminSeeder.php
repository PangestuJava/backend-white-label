<?php

namespace Database\Seeders\Permission;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'index user', 'group' => 'user'],
            ['name' => 'get user', 'group' => 'user'],
            ['name' => 'create user', 'group' => 'user'],
            ['name' => 'update user', 'group' => 'user'],
            ['name' => 'delete user', 'group' => 'user'],
            ['name' => 'reset password user', 'group' => 'user'],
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
