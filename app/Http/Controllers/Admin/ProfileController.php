<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\ProfileService;
use App\Http\Requests\Admin\Update\UpdateProfileAdminRequest;
use App\Http\Requests\Admin\Update\UpdatePasswordAdminRequest;
use App\Http\Resources\Admin\Detail\ProfileAdminDetailResource;

class ProfileController extends Controller
{
    protected $profileService;

    public function __construct(ProfileService $profileService)
    {
        $this->profileService = $profileService;
    }

    public function get()
    {
        $uuid = auth()->user()->uuid;

        $profile = $this->profileService->findByUuidWithRelation($uuid, ['userDetail', 'userPasswords']);

        $this->profileService->handleResourceNotExist($profile);

        return $this->profileService->success(new ProfileAdminDetailResource($profile), 200, '');
    }


    public function update(UpdateProfileAdminRequest $updateProfileAdminRequest)
    {
        $uuid = auth()->user()->uuid;

        $result = $this->profileService->findByUuid($uuid);

        $this->profileService->handleResourceNotExist($result);

        $data = $updateProfileAdminRequest->validated();

        $profile = $this->profileService->updateProfileWithFile($uuid, $data, 'user_id', 'image');

        return $this->profileService->success(new ProfileAdminDetailResource($profile), 200, 'Profile Updated Successfully');
    }


    public function updatePassword(UpdatePasswordAdminRequest $updatePasswordAdminRequest)
    {
        $uuid = auth()->user()->uuid;

        $result = $this->profileService->findByUuid($uuid);

        $this->profileService->handleResourceNotExist($result);

        $data = $updatePasswordAdminRequest->validated();

        $profile = $this->profileService->updateWithRelationHashedPasswordByUuid($uuid, $data);

        return $this->profileService->success('', 200, 'Password Updated Successfully');
    }
}
