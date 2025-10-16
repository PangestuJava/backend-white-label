<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use App\Services\Admin\CompanyService;
use App\Http\Resources\Admin\Index\CompanyResource;
use App\Http\Requests\Admin\Store\StoreCompanyRequest;
use App\Http\Requests\Admin\Update\UpdateCompanyRequest;
use App\Http\Resources\Admin\Detail\DetailCompanyResource;
use App\Http\Requests\Admin\Update\UpdateStatusCompanyRequest;
use App\Http\Requests\Admin\Update\UpdateCompanyApproveRequest;

class CompanyController extends Controller
{
    protected $companyService;

    public function __construct(CompanyService $companyService)
    {
        $this->companyService = $companyService;
        $this->middleware(['permission:get company'], ['only' => ['get']]);
        $this->middleware(['permission:index company'], ['only' => ['index']]);
        $this->middleware(['permission:create company'], ['only' => ['store']]);
        $this->middleware(['permission:update company'], ['only' => ['update']]);
        $this->middleware(['permission:delete company'], ['only' => ['destroy']]);
        $this->middleware(['permission:approve company'], ['only' => ['approve']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->input('search', '');

        $companies = $this->companyService->search(['businessType', 'user', 'user.userDetail'], 10, $query, ['name', 'country', 'pic', 'approval']);

        return $this->companyService->successPaginate(CompanyResource::collection($companies), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCompanyRequest $storeCompanyRequest)
    {
        $data = $storeCompanyRequest->validated();

        $company = $this->companyService->createCompany($data);

        return $this->companyService->success(new DetailCompanyResource($company), 201, 'Company Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function get(string $uuid)
    {
        $company = $this->companyService->findByUuidWithRelation($uuid, ['user', 'user.userDetail', 'companyAccount', 'companyAccount.userDetail', 'businessType', 'feeEvent']);

        return $this->companyService->success(new DetailCompanyResource($company), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCompanyRequest $updateCompanyRequest, string $uuid)
    {
        $data = $updateCompanyRequest->validated();

        $company = $this->companyService->updateCompany($data, $uuid);

        return $this->companyService->success(new DetailCompanyResource($company), 200, 'Company Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $uuid)
    {
        $this->companyService->destroyByUuid($uuid);

        return $this->companyService->success('', 200, 'Company Deleted Successfully');
    }

    public function approve(UpdateCompanyApproveRequest $updateCompanyApproveRequest, string $uuid)
    {
        $data = $updateCompanyApproveRequest->validated();

        $company = $this->companyService->updateByUuid($uuid, $data);

        return $this->companyService->success(new CompanyResource($company), 200, 'Company Approve Updated Successfully');
    }

    /**
     * Update Status the specified resource in storage.
     */
    public function updateStatus(UpdateStatusCompanyRequest $request, string $uuid)
    {
        $data = $request->validated();

        $company = $this->companyService->updateByUuid($uuid, $data);

        return $this->companyService->success(new DetailCompanyResource($company), 200, 'Updated Company Status Successfully');
    }

    /**
     * Generate contract for the specified company.
     */
    public function generateContract(string $uuid)
    {
        $company = $this->companyService->findByUuid($uuid);

        $pdf = Pdf::loadView('pdf.contract', compact('company'));

        return $pdf->stream('contract.pdf');
    }
}
