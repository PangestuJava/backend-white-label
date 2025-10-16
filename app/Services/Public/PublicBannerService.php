<?php

namespace App\Services\Public;

use App\Models\Banner;
use App\Traits\Http\HasHttpResponse;

/**
 * Class PublicBannerService.
 */
class PublicBannerService
{
    use HasHttpResponse;

    protected $model;

    public function __construct(Banner $banner)
    {
        $this->model = $banner;
    }

    public function getAllRegular()
    {
        return $this->model->where('is_active', true)->get();
    }
}
