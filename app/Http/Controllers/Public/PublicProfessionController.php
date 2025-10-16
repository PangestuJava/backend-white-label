<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\Public\PublicProfessionService;
use App\Http\Resources\Public\Index\PublicProfessionResource;

class PublicProfessionController extends Controller
{
    protected $professionService;

    public function __construct(PublicProfessionService $professionService)
    {
        $this->professionService = $professionService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $professions = $this->professionService->getAll([]);

        return $this->professionService->success(PublicProfessionResource::collection($professions), 200, 'Successfully');
    }
}
