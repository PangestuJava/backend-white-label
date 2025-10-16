<?php

namespace App\Services\Public;

use App\Traits\HasBasicCrud;
use App\Models\TopicReference;
use App\Traits\Http\HasHttpResponse;

/**
 * Class PublicTopicReferenceService.
 */
class PublicTopicReferenceService
{
    use HasBasicCrud, HasHttpResponse;

    protected $model;

    public function __construct(TopicReference $topicReferenceService)
    {
        $this->model = $topicReferenceService;
    }
}
