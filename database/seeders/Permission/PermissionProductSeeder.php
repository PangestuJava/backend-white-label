<?php

namespace Database\Seeders\Permission;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PermissionProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'get product', 'group' => 'product'],
            ['name' => 'index product', 'group' => 'product'],
            ['name' => 'create product', 'group' => 'product'],
            ['name' => 'update product', 'group' => 'product'],
            ['name' => 'delete product', 'group' => 'product'],
            ['name' => 'update product status', 'group' => 'product'],

            ['name' => 'get product company', 'group' => 'product'],
            ['name' => 'index product company', 'group' => 'product'],
            ['name' => 'create product company', 'group' => 'product'],
            ['name' => 'update product company', 'group' => 'product'],
            ['name' => 'delete product company', 'group' => 'product'],
            ['name' => 'update product status company', 'group' => 'product'],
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
