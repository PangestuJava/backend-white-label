<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\BannerService;
use App\Http\Resources\Admin\Index\BannerResource;
use App\Http\Requests\Admin\Store\StoreBannerRequest;
use App\Http\Requests\Admin\Update\UpdateBannerRequest;
use App\Http\Requests\Admin\Update\UpdateBannerStatusRequest;
use App\Models\Banner;

class BannerController extends Controller
{
    protected $bannerService;

    public function __construct(BannerService $bannerService)
    {
        $this->bannerService = $bannerService;
        $this->middleware(['permission:index banner'], ['only' => ['index']]);
        $this->middleware(['permission:create banner'], ['only' => ['store']]);
        $this->middleware(['permission:update banner'], ['only' => ['update']]);
        $this->middleware(['permission:delete banner'], ['only' => ['destroy']]);
        $this->middleware(['permission:update banner status'], ['only' => ['updateStatus']]);
    }

    //only for admin
    public function index()
    {
        $banner = $this->bannerService->getAllAdmin();

        return $this->bannerService->success(BannerResource::collection($banner), 200);
    }

    public function store(StoreBannerRequest $storeBannerRequest)
    {
        $data = $storeBannerRequest->validated();

        $banner = $this->bannerService->createWithFileUpload($data, 'image');

        return $this->bannerService->success(new BannerResource($banner), 201, 'Banner Created Successfully');
    }

    public function update($uuid, UpdateBannerRequest $updateBannerRequest)
    {
        $data = $updateBannerRequest->validated();

        if (isset($data['image'])) {
            $banner = $this->bannerService->updateWithFileUploadUuid($uuid, $data, 'image');
        } else {
            $banner = $this->bannerService->updateByUuid($uuid, $data);
        }

        return $this->bannerService->success(new BannerResource($banner), 200, 'Banner Updated Successfully');
    }

    public function destroy($uuid)
    {
        $this->bannerService->destroyWithFileUuid($uuid, 'image');

        return $this->bannerService->success(null, 200, 'Banner Deleted Successfully');
    }

    public function updateStatus($uuid, UpdateBannerStatusRequest $updateBannerStatusRequest)
    {
        $data = $updateBannerStatusRequest->validated();

        $banner = $this->bannerService->updateStatus($uuid, $data);

        return $this->bannerService->success(new BannerResource($banner), 200, 'Banner Status Updated Successfully');
    }
}
