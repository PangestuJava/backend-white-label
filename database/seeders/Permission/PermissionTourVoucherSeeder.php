<?php

namespace Database\Seeders\Permission;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PermissionTourVoucherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'get tour voucher', 'group' => 'tour voucher'],
            ['name' => 'index tour voucher', 'group' => 'tour voucher'],
            ['name' => 'create tour voucher', 'group' => 'tour voucher'],
            ['name' => 'update tour voucher', 'group' => 'tour voucher'],
            ['name' => 'delete tour voucher', 'group' => 'tour voucher'],

            ['name' => 'get tour voucher company', 'group' => 'tour voucher'],
            ['name' => 'index tour voucher company', 'group' => 'tour voucher'],
            ['name' => 'create tour voucher company', 'group' => 'tour voucher'],
            ['name' => 'update tour voucher company', 'group' => 'tour voucher'],
            ['name' => 'delete tour voucher company', 'group' => 'tour voucher'],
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
