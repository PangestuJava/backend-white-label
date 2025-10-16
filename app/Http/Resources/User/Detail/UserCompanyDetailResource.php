<?php

namespace App\Http\Resources\User\Detail;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserCompanyDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'company_name' => $this->name,
            'business_type' => $this->businessType->name,
            'owner' => $this->user->userDetail->first_name .
                ($this->user->userDetail->middle_name ? ' ' . $this->user->userDetail->middle_name : '') .
                ($this->user->userDetail->last_name ? ' ' . $this->user->userDetail->last_name : ''),
            'owner_phone_number' => $this->user->userDetail->phone,
            'pic' => $this->pic,
            'pic_phone_number' => $this->pic_contact,
            'country' => $this->country,
            'province' => $this->province,
            'city' => $this->city,
            'postal_code' => $this->postal_code,
            'company_address' => $this->address,
            'status' => $this->is_approve,
            'image' => $this->image
        ];
    }
}
