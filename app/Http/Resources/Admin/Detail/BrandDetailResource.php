<?php

namespace App\Http\Resources\Admin\Detail;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BrandDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "uuid" => $this->uuid,
            "name" => $this->name,
            "business_type" => [
                'value' => $this->businessType->id,
                'label' => $this->businessType->name,
            ],
            "pic" => $this->pic,
            'pic_country_code' => $this->pic_country_code,
            "pic_contact" => $this->pic_contact,
            "country" => $this->country,
            "province" => $this->province,
            "city" => $this->city,
            "address" => $this->address,
            "postal_code" => $this->postal_code,
            'status' => $this->is_active,
            'image' => $this->image,
        ];
    }
}
