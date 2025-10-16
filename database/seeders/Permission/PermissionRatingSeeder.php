<?php

namespace Database\Seeders\Permission;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PermissionRatingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'get rating admin', 'group' => 'rating'],
            ['name' => 'index rating admin', 'group' => 'rating'],
            ['name' => 'create rating admin', 'group' => 'rating'],
            ['name' => 'update rating admin', 'group' => 'rating'],
            ['name' => 'delete rating admin', 'group' => 'rating'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission['name']], $permission);
        }

        $role_it = Role::where('name', 'Masters')->first();

        $role_it->givePermissionTo(array_column($permissions, 'name'));

        $it = User::findOrFail(1);
        $it->givePermissionTo(array_column($permissions, 'name'));
    }
}
