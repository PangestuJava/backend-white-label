<?php

namespace App\Services\Admin;

use App\Traits\HasBasicCrud;
use App\Traits\HasBasicSearch;
use Spatie\Permission\Models\Role;
use App\Traits\Http\HasHttpResponse;
use Spatie\Permission\Models\Permission;

/**
 * Class RoleService.
 */
class RoleService
{
    use HasBasicCrud, HasHttpResponse, HasBasicSearch;

    protected $model;

    public function __construct(Role $role)
    {
        $this->model = $role;
    }

    public function getAllRole()
    {
        $query = $this->model->latest()->get();

        return $query->pluck('name');
    }

    public function getName(string $name, array $relation = [])
    {
        $data = $this->model->where('name', $name)->with($relation)->latest()->first();

        $this->handleResourceNotExist($data);

        return $data;
    }

    public function createRolePermission(array $data)
    {
        $role = $this->createRole($data['name']);

        if (isset($data['permissions'])) {
            $this->assignPermissionsToRole($role, $data['permissions']);
        }

        return $role;
    }

    public function updateRolePermission(array $data, string $name)
    {
        // Get the role by name
        $role = $this->getName($name);

        $this->handleResourceNotExist($role);

        // Update the role name if provided
        if (isset($data['name'])) {
            $role->update(['name' => $data['name']]);
        }

        // Sync permissions if provided
        if (isset($data['permissions'])) {
            $permissions = [];
            foreach ($data['permissions'] as $permissionName) {
                $permission = Permission::where('name', $permissionName)->first();

                $this->handleResourceNotExist($permission);

                if ($permission) {
                    $permissions[] = $permission->name;
                }
            }
            $role->syncPermissions($permissions);
        }

        return $role;
    }

    public function destroy(string $name)
    {
        $role = $this->getName($name);

        $this->handleResourceNotExist($role);

        return $role->delete();
    }

    protected function createRole(string $roleName)
    {
        $role = $this->model->create(['name' => $roleName, 'guard_name' => 'web']);

        return $role;
    }

    protected function assignPermissionsToRole(Role $role, array $permissions)
    {
        $permissionsModels = collect($permissions)->map(function ($permission) {
            return Permission::firstOrCreate(['name' => $permission]);
        });

        $role->syncPermissions($permissionsModels);

        return $role;
    }
}
