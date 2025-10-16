<?php

namespace App\Http\Resources\Admin\Index;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Admin\Index\MediaUnitResource;

class UnitResource extends JsonResource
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
            'name' => $this->name,
            'brand' => $this->brand->name,
            'business_type' => $this->businessType,
            'owner' => $this->brand->company->user->userDetail->first_name .
                ($this->brand->company->user->userDetail->middle_name ? ' ' . $this->brand->company->user->userDetail->middle_name : '') .
                ($this->brand->company->user->userDetail->last_name ? ' ' . $this->brand->company->user->userDetail->last_name : ''),
            'pic' => $this->pic,
            'pic_contact' => $this->pic_contact,
            'country' => $this->country,
            'url_website' => $this->url_website,
            'url_maps' => $this->url_maps,
            'images' => MediaUnitResource::collection($this->whenLoaded('mediaUnits')),
        ];
    }
}
