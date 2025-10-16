<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Services\Admin\RoleService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Store\StoreRoleRequest;
use App\Http\Requests\Admin\Update\UpdateRoleRequest;
use App\Http\Resources\Admin\Index\RoleIndexResource;
use App\Http\Resources\Admin\Detail\RoleDetailResource;

class RoleController extends Controller
{
    protected $roleService;

    public function __construct(RoleService $roleService)
    {
        $this->roleService = $roleService;
        $this->middleware(['permission:get role'], ['only' => ['get']]);
        $this->middleware(['permission:index role'], ['only' => ['index']]);
        $this->middleware(['permission:create role'], ['only' => ['store']]);
        $this->middleware(['permission:update role'], ['only' => ['update']]);
        $this->middleware(['permission:delete role'], ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->input('search', '');

        $roles = $this->roleService->search(['permissions'], 10, $query, ['name']);

        return $this->roleService->successPaginate(RoleIndexResource::collection($roles), 200);
    }

    /**
     * Display a get of the resource.
     */
    public function get(string $name)
    {
        $roles = $this->roleService->getName($name, ['permissions']);

        return $this->roleService->success(new RoleDetailResource($roles), 200, 'Successfully');
    }

    /**
     * Display a store of the resource.
     */
    public function store(StoreRoleRequest $roleRequest)
    {
        $data = $roleRequest->validated();

        $role = $this->roleService->createRolePermission($data);

        return $this->roleService->success(new RoleDetailResource($role), 200, 'Successfully');
    }

    /**
     * Display a update of the resource.
     */
    public function update(UpdateRoleRequest $roleRequest, string $name)
    {
        $data = $roleRequest->validated();

        $role = $this->roleService->updateRolePermission($data, $name);

        return $this->roleService->success(new RoleDetailResource($role), 200, 'Successfully');
    }

    /**
     * Display a destroy of the resource.
     */
    public function destroy(string $name)
    {
        $role = $this->roleService->destroy($name);

        return $this->roleService->success($role, 200, 'Successfully');
    }

    /**
     * Display a listing of the resource.
     */
    public function allRoles()
    {
        $roles = $this->roleService->getAllRole();

        $formattedRoles = $roles->map(function ($role) {
            return [
                'label' => $role,
                'value' => $role
            ];
        });

        return response()->json(['data' => $formattedRoles], 200);
    }
}
