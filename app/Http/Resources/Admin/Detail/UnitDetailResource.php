<?php

namespace App\Http\Resources\Admin\Detail;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Admin\Index\MediaUnitResource;

class UnitDetailResource extends JsonResource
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
            'brand' => $this->whenLoaded('brand', function () {
                return [
                    'id' => $this->brand->id,
                    'name' => $this->brand->name,
                ];
            }),
            'business_type' => $this->whenLoaded('businessType', function () {
                return [
                    'id' => $this->businessType->id,
                    'name' => $this->businessType->name,
                ];
            }),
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
