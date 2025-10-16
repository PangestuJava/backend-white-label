<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Services\Company\CompanyProfileService;
use App\Http\Requests\Company\Update\UpdateCompanyRequest;
use App\Http\Requests\Company\Update\UpdatePasswordRequest;
use App\Http\Resources\Company\Detail\DetailCompanyResource;

class CompanyProfileController extends Controller
{
    protected $companyProfileService;

    public function __construct(CompanyProfileService $companyProfileService)
    {
        $this->companyProfileService = $companyProfileService;
        $this->middleware(['permission:get profile company'], ['only' => ['get']]);
        $this->middleware(['permission:update profile company'], ['only' => ['update']]);
        $this->middleware(['permission:update password company'], ['only' => ['updatePassword']]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCompanyRequest $updateCompanyRequest)
    {
        $data = $updateCompanyRequest->validated();

        $uuid = auth()->user()->companyAccount->uuid;

        $company = $this->companyProfileService->updateCompany($data, $uuid);

        return $this->companyProfileService->success(new DetailCompanyResource($company), 200, 'Company Updated Successfully');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function get()
    {
        $uuid = auth()->user()->companyAccount->uuid;

        $company = $this->companyProfileService->findByUuidWithRelation($uuid, ['user', 'user.userDetail', 'companyAccount', 'companyAccount.userDetail', 'businessType', 'feeEvent']);

        return $this->companyProfileService->success(new DetailCompanyResource($company), 200);
    }

    public function updatePassword(UpdatePasswordRequest $updatePasswordRequest)
    {
        $uuid = auth()->user()->uuid;

        $data = $updatePasswordRequest->validated();

        $this->companyProfileService->changePassword($uuid, $data);

        return $this->companyProfileService->success('', 200, 'Password Updated Successfully');
    }
}
