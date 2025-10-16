<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\User\ProfileUserService;
use App\Http\Requests\User\Update\UpdateProfileUserRequest;
use App\Http\Requests\User\Update\UpdatePasswordUserRequest;
use App\Http\Resources\User\Detail\ProfileUserDetailResource;

class ProfileUserController extends Controller
{
    protected $profileUserService;

    public function __construct(ProfileUserService $profileUserService)
    {
        $this->profileUserService = $profileUserService;
    }

    public function get()
    {
        $uuid = auth()->user()->uuid;

        $profileUser = $this->profileUserService->findByUuidWithRelation($uuid, ['userDetail', 'userPasswords']);

        $this->profileUserService->handleResourceNotExist($profileUser);

        return $this->profileUserService->success(new ProfileUserDetailResource($profileUser), 200, '');
    }

    public function update(UpdateProfileUserRequest $updateProfileUserRequest)
    {
        $uuid = auth()->user()->uuid;

        $result = $this->profileUserService->findByUuid($uuid);

        $this->profileUserService->handleResourceNotExist($result);

        $data = $updateProfileUserRequest->validated();

        $reference = $this->profileUserService->updateReference($uuid, $data);

        $profileUser = $this->profileUserService->updateProfileWithFile($uuid, $data, 'user_id', 'image');

        return $this->profileUserService->success(new ProfileUserDetailResource($profileUser->loadMissing('userDetail')), 200, 'Profile Updated Successfully');
    }

    public function updatePasswordUser(UpdatePasswordUserRequest $updatePasswordUserRequest)
    {
        $uuid = auth()->user()->uuid;

        $result = $this->profileUserService->findByUuid($uuid);

        $this->profileUserService->handleResourceNotExist($result);

        $data = $updatePasswordUserRequest->validated();

        $profileUser = $this->profileUserService->updateWithRelationCheckHashedPasswordByUuid($uuid, $data);

        return $this->profileUserService->success('', 200, 'Password Updated Successfully');
    }
}
