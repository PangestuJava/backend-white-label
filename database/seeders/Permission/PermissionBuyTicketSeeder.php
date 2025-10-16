<?php

namespace Database\Seeders\Permission;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PermissionBuyTicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'get buy ticket', 'group' => 'event buy ticket'],
            ['name' => 'index buy ticket', 'group' => 'event buy ticket'],
            ['name' => 'create buy ticket', 'group' => 'event buy ticket'],
            ['name' => 'update buy ticket', 'group' => 'event buy ticket'],
            ['name' => 'delete buy ticket', 'group' => 'event buy ticket'],

            ['name' => 'get buy ticket user', 'group' => 'event buy ticket'],
            ['name' => 'index buy ticket user', 'group' => 'event buy ticket'],
            ['name' => 'create buy ticket user', 'group' => 'event buy ticket'],
            ['name' => 'update buy ticket user', 'group' => 'event buy ticket'],
            ['name' => 'delete buy ticket user', 'group' => 'event buy ticket'],

            ['name' => 'get buy ticket company', 'group' => 'event buy ticket'],
            ['name' => 'index buy ticket company', 'group' => 'event buy ticket'],
            ['name' => 'create buy ticket company', 'group' => 'event buy ticket'],
            ['name' => 'update buy ticket company', 'group' => 'event buy ticket'],
            ['name' => 'delete buy ticket company', 'group' => 'event buy ticket'],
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
