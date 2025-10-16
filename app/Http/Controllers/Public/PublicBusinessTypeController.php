<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\Public\PublicBusinessTypeService;
use App\Http\Resources\Public\Index\PublicBusinessTypeResource;

class PublicBusinessTypeController extends Controller
{
    protected $businessTypeService;

    public function __construct(PublicBusinessTypeService $businessTypeService)
    {
        $this->businessTypeService = $businessTypeService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $businessTypes = $this->businessTypeService->getAll([]);

        return $this->businessTypeService->success(PublicBusinessTypeResource::collection($businessTypes), 200, 'Successfully');
    }
}
