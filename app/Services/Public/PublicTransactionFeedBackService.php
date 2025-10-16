<?php

namespace App\Services\Public;

use App\Models\FeedBack;
use App\Traits\HasBasicCrud;
use App\Traits\Http\HasHttpResponse;

/**
 * Class PublicTransactionFeedBackService.
 */
class PublicTransactionFeedBackService
{
    use HasBasicCrud, HasHttpResponse;

    protected $model;

    public function __construct(FeedBack $feedBack)
    {
        $this->model = $feedBack;
    }

    public function store(array $data)
    {
        $user = null;

        if (auth('sanctum')->check()) {
            $user = auth('sanctum')->user();
        } elseif (auth()->check()) {
            $user = auth()->id();
        }

        if ($user) {
            $data['name'] = $user->userDetail->full_name;
        }

        return $this->model->create($data);
    }
}
