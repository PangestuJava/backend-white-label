<?php

namespace Database\Seeders\Permission;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PermissionParticipantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'index participant', 'group' => 'event participant'],
            ['name' => 'delete participant', 'group' => 'event participant'],
            ['name' => 'export participant', 'group' => 'event participant'],
            ['name' => 'restore participant', 'group' => 'event participant'],
            ['name' => 'resend participant email', 'group' => 'event participant'],

            ['name' => 'index participant', 'group' => 'event participant'],
            ['name' => 'delete participant', 'group' => 'event participant'],
            ['name' => 'export participant', 'group' => 'event participant'],
            ['name' => 'restore participant', 'group' => 'event participant'],
            ['name' => 'resend participant email', 'group' => 'event participant'],

            ['name' => 'index participant', 'group' => 'event participant'],
            ['name' => 'delete participant', 'group' => 'event participant'],
            ['name' => 'export participant', 'group' => 'event participant'],
            ['name' => 'restore participant', 'group' => 'event participant'],
            ['name' => 'resend participant email', 'group' => 'event participant'],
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
