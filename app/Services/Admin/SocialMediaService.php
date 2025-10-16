<?php

namespace App\Services\Admin;

use App\Models\SocialMedia;
use App\Traits\HasBasicCrud;
use App\Traits\HasBasicSearch;
use App\Traits\HasFileUpload;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Pagination\LengthAwarePaginator;

class SocialMediaService
{
    use HasBasicCrud, HasHttpResponse, HasFileUpload, HasBasicSearch;

    protected $model;

    public function __construct(SocialMedia $socialMedia)
    {
        $this->model = $socialMedia;

        $this->setModel($socialMedia);
    }
}
