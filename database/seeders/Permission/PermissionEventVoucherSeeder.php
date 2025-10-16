<?php

namespace Database\Seeders\Permission;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PermissionEventVoucherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'get event voucher', 'group' => 'event voucher'],
            ['name' => 'index event voucher', 'group' => 'event voucher'],
            ['name' => 'create event voucher', 'group' => 'event voucher'],
            ['name' => 'update event voucher', 'group' => 'event voucher'],
            ['name' => 'delete event voucher', 'group' => 'event voucher'],

            ['name' => 'get event voucher user', 'group' => 'event voucher'],
            ['name' => 'index event voucher user', 'group' => 'event voucher'],
            ['name' => 'create event voucher user', 'group' => 'event voucher'],
            ['name' => 'update event voucher user', 'group' => 'event voucher'],
            ['name' => 'delete event voucher user', 'group' => 'event voucher'],

            ['name' => 'get event voucher company', 'group' => 'event voucher'],
            ['name' => 'index event voucher company', 'group' => 'event voucher'],
            ['name' => 'create event voucher company', 'group' => 'event voucher'],
            ['name' => 'update event voucher company', 'group' => 'event voucher'],
            ['name' => 'delete event voucher company', 'group' => 'event voucher'],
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
