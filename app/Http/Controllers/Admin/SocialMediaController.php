<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Store\StoreSocialMediaRequest;
use App\Http\Requests\Admin\Update\UpdateSocialMediaRequest;
use App\Http\Resources\Admin\Index\SocialMediaResource;
use App\Services\Admin\SocialMediaService;

class SocialMediaController extends Controller
{
    protected $socialMediaService;

    public function __construct(SocialMediaService $socialMediaService)
    {
        $this->socialMediaService = $socialMediaService;
        $this->middleware(['permission:get social media'], ['only' => ['get']]);
        $this->middleware(['permission:index social media'], ['only' => ['index']]);
        $this->middleware(['permission:create social media'], ['only' => ['store']]);
        $this->middleware(['permission:update social media'], ['only' => ['update']]);
        $this->middleware(['permission:delete social media'], ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $query = $request->input('search', '');

        $socialMedia = $this->socialMediaService->search([], 10, $query, ['name']);

        return $this->socialMediaService->successPaginate(SocialMediaResource::collection($socialMedia), 200, 'Successfully');
    }

    public function store(StoreSocialMediaRequest $storeSocialMediaRequest)
    {
        $data = $storeSocialMediaRequest->validated();

        $socialMedia = $this->socialMediaService->createWithFileUpload($data, 'image');

        return $this->socialMediaService->success(new SocialMediaResource($socialMedia), 201, 'Social Media Created Successfully');
    }

    public function get(string $id)
    {
        $result = $this->socialMediaService->findById($id);

        $this->socialMediaService->handleResourceNotExist($result);

        return $this->socialMediaService->success(new SocialMediaResource($result), 200, 'Successfully');
    }

    public function update(UpdateSocialMediaRequest $updateSocialMediaRequest, string $id)
    {
        $result = $this->socialMediaService->findById($id);

        $this->socialMediaService->handleResourceNotExist($result);

        $data = $updateSocialMediaRequest->validated();

        $socialMedia = $this->socialMediaService->updateWithFileUploadId($id, $data, 'image');

        return $this->socialMediaService->success(new SocialMediaResource($socialMedia), 200, 'Social Media Updated Successfully');
    }

    public function destroy(string $id)
    {
        $result = $this->socialMediaService->findById($id);

        $this->socialMediaService->handleResourceNotExist($result);

        $socialMedia = $this->socialMediaService->destroyWithFileId($id, 'image');

        return $this->socialMediaService->success('', 200, 'Social Media Deleted Successfully');
    }
}
