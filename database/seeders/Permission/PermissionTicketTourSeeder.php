<?php

namespace Database\Seeders\Permission;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PermissionTicketTourSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'get tour ticket', 'group' => 'tour ticket'],
            ['name' => 'index tour ticket', 'group' => 'tour ticket'],
            ['name' => 'create tour ticket', 'group' => 'tour ticket'],
            ['name' => 'update tour ticket', 'group' => 'tour ticket'],
            ['name' => 'delete tour ticket', 'group' => 'tour ticket'],
            ['name' => 'get tour ticket promotion', 'group' => 'tour ticket'],
            ['name' => 'create tour ticket promotion', 'group' => 'tour ticket'],
            ['name' => 'delete tour ticket promotion', 'group' => 'tour ticket'],

            ['name' => 'get tour ticket company', 'group' => 'tour ticket'],
            ['name' => 'index tour ticket company', 'group' => 'tour ticket'],
            ['name' => 'create tour ticket company', 'group' => 'tour ticket'],
            ['name' => 'update tour ticket company', 'group' => 'tour ticket'],
            ['name' => 'delete tour ticket company', 'group' => 'tour ticket'],
            ['name' => 'get tour ticket promotion company', 'group' => 'tour ticket'],
            ['name' => 'create tour ticket promotion company', 'group' => 'tour ticket'],
            ['name' => 'delete tour ticket promotion company', 'group' => 'tour ticket'],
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
