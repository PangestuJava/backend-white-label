<?php

namespace Database\Seeders\Permission;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionTopicReferenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'get topic reference', 'group' => 'topic reference'],
            ['name' => 'index topic reference', 'group' => 'topic reference'],
            ['name' => 'create topic reference', 'group' => 'topic reference'],
            ['name' => 'update topic reference', 'group' => 'topic reference'],
            ['name' => 'delete topic reference', 'group' => 'topic reference'],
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
