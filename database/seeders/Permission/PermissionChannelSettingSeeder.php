<?php

namespace Database\Seeders\Permission;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionChannelSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'index payment channel', 'group' => 'payment channel'],
            ['name' => 'get payment channel', 'group' => 'payment channel'],
            ['name' => 'create payment channel', 'group' => 'payment channel'],
            ['name' => 'update payment channel', 'group' => 'payment channel'],
            ['name' => 'update payment channel status', 'group' => 'payment channel status'],
            ['name' => 'delete payment channel', 'group' => 'payment channel'],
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
