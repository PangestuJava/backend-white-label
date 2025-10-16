<?php

namespace Database\Seeders\Permission;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PermissionTourSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'get tour', 'group' => 'tour'],
            ['name' => 'index tour', 'group' => 'tour'],
            ['name' => 'create tour', 'group' => 'tour'],
            ['name' => 'update tour', 'group' => 'tour'],
            ['name' => 'delete tour', 'group' => 'tour'],
            ['name' => 'update tour status', 'group' => 'tour'],

            ['name' => 'get tour company', 'group' => 'tour'],
            ['name' => 'index tour company', 'group' => 'tour'],
            ['name' => 'create tour company', 'group' => 'tour'],
            ['name' => 'update tour company', 'group' => 'tour'],
            ['name' => 'delete tour company', 'group' => 'tour'],
            ['name' => 'update tour status company', 'group' => 'tour'],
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
