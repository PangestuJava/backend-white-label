<?php

namespace App\Http\Controllers\Public;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Services\Public\PublicListService;
use App\Http\Resources\Admin\Index\BannerResource;

class PublicListController extends Controller
{
    protected $publicListService;

    public function __construct(PublicListService $publicListService)
    {
        $this->publicListService = $publicListService;
    }

    /**
     * Display a listing of the resource.
     */
    public function getListTourType()
    {
        $tourType = $this->publicListService->getTourType();

        return $this->publicListService->success($tourType);
    }

    public function getListCountries()
    {
        $countries = $this->publicListService->getCountries();

        return $this->publicListService->success($countries);
    }

    public function getListCity()
    {
        $city = $this->publicListService->getCity();

        return $this->publicListService->success($city);
    }

    public function listProductCategory()
    {
        $category = $this->publicListService->getProductCategory();

        return $this->publicListService->success($category);
    }

    public function listCountries(Request $request): JsonResponse
    {
        $search = $request->input('search', '');

        $countries = $this->publicListService->listCountries($search);

        return $this->publicListService->success($countries);
    }
}
