<?php

namespace Database\Seeders\Permission;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PermissionTourTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'get tour type', 'group' => 'tour type'],
            ['name' => 'index tour type', 'group' => 'tour type'],
            ['name' => 'create tour type', 'group' => 'tour type'],
            ['name' => 'update tour type', 'group' => 'tour type'],
            ['name' => 'delete tour type', 'group' => 'tour type'],

            ['name' => 'get tour type company', 'group' => 'tour type'],
            ['name' => 'index tour type company', 'group' => 'tour type'],
            ['name' => 'create tour type company', 'group' => 'tour type'],
            ['name' => 'update tour type company', 'group' => 'tour type'],
            ['name' => 'delete tour type company', 'group' => 'tour type'],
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
