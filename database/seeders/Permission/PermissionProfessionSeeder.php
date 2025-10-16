<?php

namespace Database\Seeders\Permission;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionProfessionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'get profession', 'group' => 'profession'],
            ['name' => 'index profession', 'group' => 'profession'],
            ['name' => 'create profession', 'group' => 'profession'],
            ['name' => 'update profession', 'group' => 'profession'],
            ['name' => 'delete profession', 'group' => 'profession'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission['name']], $permission);
        }

        $role_it = Role::firstOrCreate(['name' => 'Masters']);

        $role_it->givePermissionTo(array_column($permissions, 'name'));

        $it = User::findOrFail(1);
        $it->assignRole('Masters');
    }
}
