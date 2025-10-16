<?php

namespace App\Services\Admin;

use App\Models\Banner;
use App\Traits\HasFileUpload;
use App\Traits\HasBasicCrud;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Support\Facades\Storage;

/**
 * Class BannerService.
 */
class BannerService
{
    use HasBasicCrud, HasHttpResponse, HasFileUpload;

    protected $model;

    public function __construct(Banner $banner)
    {
        $this->model = $banner;

        $this->setModel($banner);
    }

    public function getAllAdmin()
    {
        return $this->getAll();
    }

    public function updateStatus($uuid, $data)
    {
        return $this->updateByUuid($uuid, $data);
    }
}
