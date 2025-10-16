<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\Public\PublicTopicReferenceService;
use App\Http\Resources\Public\Index\PublicTopicReferenceResource;

class PublicTopicReferenceController extends Controller
{
    protected $topicReferenceService;

    public function __construct(PublicTopicReferenceService $topicReferenceService)
    {
        $this->topicReferenceService = $topicReferenceService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $topicReference = $this->topicReferenceService->getAll([]);

        return $this->topicReferenceService->success(PublicTopicReferenceResource::collection($topicReference), 200, 'Successfully');
    }
}
