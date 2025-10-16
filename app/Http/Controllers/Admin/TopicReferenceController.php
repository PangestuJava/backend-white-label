<?php

namespace App\Http\Controllers\Admin;


use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Admin\TopicReferenceService;
use App\Http\Resources\Admin\Index\TopicReferenceResource;
use App\Http\Requests\Admin\Store\StoreTopicReferenceRequest;
use App\Http\Requests\Admin\Update\UpdateTopicReferenceRequest;



class TopicReferenceController extends Controller
{
    protected $topicReferenceService;

    public function __construct(TopicReferenceService $topicReferenceService)
    {
        $this->topicReferenceService = $topicReferenceService;
        $this->middleware(['permission:get topic reference'], ['only' => ['get']]);
        $this->middleware(['permission:index topic reference'], ['only' => ['index']]);
        $this->middleware(['permission:create topic reference'], ['only' => ['store']]);
        $this->middleware(['permission:update topic reference'], ['only' => ['update']]);
        $this->middleware(['permission:delete topic reference'], ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $query = $request->input('search', '');

        $topicReferences = $this->topicReferenceService->search([], 10, $query, ['name']);

        return $this->topicReferenceService->successPaginate(TopicReferenceResource::collection($topicReferences), 200);
    }

    public function store(StoreTopicReferenceRequest $request)
    {
        $data = $request->validated();

        $topicReference = $this->topicReferenceService->create($data);

        return  $this->topicReferenceService->success(new TopicReferenceResource($topicReference), 201, 'Topic Reference Created Successfully');
    }

    public function get(string $uuid)
    {
        $result = $this->topicReferenceService->findByUuid($uuid);

        return $this->topicReferenceService->success(new TopicReferenceResource($result), 200);
    }

    public function update(UpdateTopicReferenceRequest $request, string $uuid)
    {
        $data = $request->validated();

        $topicReference = $this->topicReferenceService->updateByUuid($uuid, $data);

        return $this->topicReferenceService->success(new TopicReferenceResource($topicReference), 200, 'Topic Reference Updated Successfully');
    }

    public function destroy(string $uuid)
    {
        $this->topicReferenceService->destroyByUuid($uuid);

        return $this->topicReferenceService->success('', 200, 'Topic Reference Deleted Successfully');
    }
}
