<?php

namespace App\Http\Resources\Admin\Index;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChannelSettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid'          => $this->uuid,
            'payment_type'  => $this->payment_type,
            'name'          => $this->name,
            'value_type'    => $this->value_type,
            'real_value'    => $this->real_value,
            'value'         => $this->value,
            'payment_config' => $this->payment_config,
            'image'         => $this->image,
            'status'        => $this->is_active
        ];
    }
}
