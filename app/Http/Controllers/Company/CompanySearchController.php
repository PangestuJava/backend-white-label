<?php

namespace App\Http\Controllers\Company;

use App\Models\Event;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Company\CompanySearchService;

class CompanySearchController extends Controller
{
    protected $companySeaCompanySearchService;

    public function __construct(CompanySearchService $companySeaCompanySearchService)
    {
        $this->companySeaCompanySearchService = $companySeaCompanySearchService;
    }

    /**
     * Display a search of the admin.
     */
    public function users(Request $request)
    {
        $query = $request->input('search', '');

        $users = $this->companySeaCompanySearchService->getAllUser($query);

        return $this->companySeaCompanySearchService->success($users);
    }
}
