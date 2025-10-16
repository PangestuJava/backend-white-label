<?php

namespace App\Http\Controllers\Admin;

use App\Services\Admin\UserService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Index\UserRequest;
use App\Http\Resources\Admin\Index\UserResource;
use App\Http\Resources\Admin\Index\ClientResource;
use App\Http\Requests\Admin\Store\StoreUserRequest;
use App\Http\Requests\Admin\Update\UpdateUserRequest;
use App\Http\Resources\Admin\Create\UserCreateResource;
use App\Http\Resources\Admin\Detail\UserDetailResource;

class UserController extends Controller
{
    protected $UserService;

    public function __construct(UserService $UserService)
    {
        $this->UserService = $UserService;
        $this->middleware(['permission:get user'], ['only' => ['get']]);
        $this->middleware(['permission:index user'], ['only' => ['index']]);
        $this->middleware(['permission:create user'], ['only' => ['store']]);
        $this->middleware(['permission:update user'], ['only' => ['update']]);
        $this->middleware(['permission:delete user'], ['only' => ['destroy']]);
        $this->middleware(['permission:reset user password'], ['only' => ['resetPassword']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(UserRequest $request)
    {
        $data = $request->validated();

        $admins = $this->UserService->searchUser(['userDetail', 'userPasswords'], $data['is_admin'] == 0 && $data['is_company'] == 0 ? 10 : 9, $data['search'] ?? '', ['username', 'email'], $data);

        if ($data['is_admin'] == 0 && $data['is_company'] == 0) {
            return $this->UserService->successPaginate(ClientResource::collection($admins), 200);
        } else {
            return $this->UserService->successPaginate(UserResource::collection($admins), 200);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();

        $result = $this->UserService->createWithFileUploadUser($data, 'image');

        $result['user']->load(['userDetail', 'roles']);

        return $this->UserService->success(new UserCreateResource($result['user'], $result['user_detail']), 201, 'User Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function get(string $uuid)
    {
        $result = $this->UserService->findByUuidWithRelation($uuid, ['userDetail', 'userPasswords', 'roles']);

        return $this->UserService->success(new UserDetailResource($result), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, string $uuid)
    {
        $data = $request->validated();

        $userDetail = $this->UserService->updateWithFileUploadUser($data, $uuid, 'image');

        $userDetail['user']->load(['userDetail', 'roles']);

        return $this->UserService->success(new UserCreateResource($userDetail['user'], $userDetail['user_detail']), 200, 'User Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $uuid)
    {
        $result = $this->UserService->deleteWithFileUploadUser($uuid, 'image');

        return $this->UserService->success('', 200, 'User Deleted Successfully');
    }

    /**
     * Reset password the specified resource from storage.
     */
    public function resetPassword(string $uuid)
    {
        $resetPassword = $this->UserService->resetPassword($uuid);

        return $this->UserService->success($resetPassword, 200, 'User Reset Password Successfully');
    }
}
