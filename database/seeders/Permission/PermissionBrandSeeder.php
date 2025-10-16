<?php

namespace Database\Seeders\Permission;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionBrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'index brand', 'group' => 'brand'],
            ['name' => 'create brand', 'group' => 'brand'],
            ['name' => 'update brand', 'group' => 'brand'],
            ['name' => 'delete brand', 'group' => 'brand'],
            ['name' => 'update brand status', 'group' => 'brand'],

            ['name' => 'index brand user', 'group' => 'brand'],
            ['name' => 'create brand user', 'group' => 'brand'],
            ['name' => 'update brand user', 'group' => 'brand'],
            ['name' => 'delete brand user', 'group' => 'brand'],
            ['name' => 'update brand status user', 'group' => 'brand'],

            ['name' => 'index brand company', 'group' => 'brand'],
            ['name' => 'create brand company', 'group' => 'brand'],
            ['name' => 'update brand company', 'group' => 'brand'],
            ['name' => 'delete brand company', 'group' => 'brand'],
            ['name' => 'update brand status company', 'group' => 'brand'],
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
