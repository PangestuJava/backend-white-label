<?php

namespace App\Services\Admin;

use App\Traits\HasBasicCrud;
use App\Models\TopicReference;
use App\Traits\HasBasicSearch;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Pagination\LengthAwarePaginator;

class TopicReferenceService
{
    use HasBasicCrud, HasHttpResponse, HasBasicSearch;

    protected $model;

    public function __construct(TopicReference $topicReferenceService)
    {
        $this->model = $topicReferenceService;
    }
}
