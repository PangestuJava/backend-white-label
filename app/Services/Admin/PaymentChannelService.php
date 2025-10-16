<?php

namespace App\Services\Admin;

use App\Models\ChannelSetting;
use App\Traits\HasBasicCrud;
use App\Traits\HasBasicSearch;
use App\Traits\HasFileUpload;
use App\Traits\Http\HasHttpResponse;

/**
 * Class PaymentChannelService.
 */
class PaymentChannelService
{
    use HasBasicCrud, HasHttpResponse, HasBasicSearch, HasFileUpload;

    protected $model;

    public function __construct(ChannelSetting $channelChannelSetting)
    {
        $this->model = $channelChannelSetting;

        $this->setModel($channelChannelSetting);
    }

    public function updateChannelStatus(string $uuid)
    {
        $channel = $this->model->where('uuid', $uuid)->first();

        $this->handleResourceNotExist($channel);

        $channel->is_active = !$channel->is_active;

        $channel->save();
    }
}
