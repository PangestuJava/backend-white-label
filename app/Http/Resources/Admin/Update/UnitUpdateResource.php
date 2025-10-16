<?php

namespace App\Http\Resources\Admin\Update;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UnitUpdateResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'pic' => $this->pic,
            'pic_contact' => $this->pic_contact,
            'url_website' => $this->url_website,
            'url_maps' => $this->url_maps,
        ];
    }
}
