<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\Public\PublicBannerService;
use App\Http\Resources\Admin\Index\BannerResource;

class PublicBannerController extends Controller
{
    protected $bannerService;

    public function __construct(PublicBannerService $bannerService)
    {
        $this->bannerService = $bannerService;
    }

    public function index()
    {
        $banner = $this->bannerService->getAllRegular();

        return $this->bannerService->success(BannerResource::collection($banner), 200);
    }
}
