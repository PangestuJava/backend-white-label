<?php

namespace App\Services\Public;

use App\Models\ChannelSetting;
use App\Traits\HasBasicCrud;
use App\Traits\Http\HasHttpResponse;

/**
 * Class PublicGetService.
 */
class PublicGetService
{
    use HasHttpResponse, HasBasicCrud;

    protected $model;

    public function __construct(ChannelSetting $channelSetting)
    {
        $this->model = $channelSetting;
    }

    public function paymentChannel()
    {
        $channels = $this->model->where('is_active', true)->get();

        if ($channels->isEmpty()) {
            return collect(); // Kembalikan collection kosong, bukan null
        }

        return $channels->groupBy('payment_type')->flatten(1); // Flatten agar tidak nested
    }
}
