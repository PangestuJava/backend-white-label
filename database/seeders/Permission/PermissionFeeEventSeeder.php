<?php

namespace Database\Seeders\Permission;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PermissionFeeEventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'get fee event', 'group' => 'fee event'],
            ['name' => 'index fee event', 'group' => 'fee event'],
            ['name' => 'create fee event', 'group' => 'fee event'],
            ['name' => 'update fee event', 'group' => 'fee event'],
            ['name' => 'delete fee event', 'group' => 'fee event'],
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
