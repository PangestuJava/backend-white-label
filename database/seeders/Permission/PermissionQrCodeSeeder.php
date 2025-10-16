<?php

namespace Database\Seeders\Permission;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionQrCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'get qr code', 'group' => 'qr code'],
            ['name' => 'create qr code', 'group' => 'qr code'],

            ['name' => 'get qr code user', 'group' => 'qr code'],
            ['name' => 'create qr code user', 'group' => 'qr code'],

            ['name' => 'get qr code company', 'group' => 'qr code'],
            ['name' => 'create qr code company', 'group' => 'qr code'],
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
