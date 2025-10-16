<?php

namespace App\Http\Controllers\Admin;

use App\Models\Event;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Admin\SearchService;

class SearchController extends Controller
{
    protected $searchService;

    public function __construct(SearchService $searchService)
    {
        $this->searchService = $searchService;
    }

    /**
     * Display a search of the permission.
     */
    public function permissions(Request $request)
    {
        $query = $request->input('search', '');

        $roles = $this->searchService->getAllPermission($query);

        return $this->searchService->success($roles);
    }

    /**
     * Display a search of the admin.
     */
    public function admins(Request $request)
    {
        $query = $request->input('search', '');

        $admins = $this->searchService->getAllAdmin($query);

        return $this->searchService->success($admins);
    }

    /**
     * Display a search of the brand.
     */
    public function brands(Request $request)
    {
        $query = $request->input('search', '');

        $brands = $this->searchService->getAllBrands($query);

        return $this->searchService->success($brands);
    }

    /**
     * Display a search of the company.
     */
    public function companies(Request $request)
    {
        $query = $request->input('search', '');

        $company = $this->searchService->getAllCompanies($query);

        return $this->searchService->success($company);
    }

    /**
     * Get classes by event ID.
     *
     * @param string $uuid
     */
    public function classes(string $uuid)
    {
        $event = Event::where('uuid', $uuid)->first();

        $this->searchService->handleResourceNotExist($event);

        $classes = $this->searchService->getAllClassesByUuidEvent($event->id);

        return $this->searchService->success($classes);
    }

    /**
     * Display a search of the brand.
     */
    public function tourTypes(Request $request)
    {
        $query = $request->input('search', '');

        $brands = $this->searchService->getAllTourTypes($query);

        return $this->searchService->success($brands);
    }
}
