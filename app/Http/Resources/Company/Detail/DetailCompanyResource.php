<?php

namespace App\Http\Resources\Company\Detail;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailCompanyResource extends JsonResource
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
            'postal_code' => $this->postal_code,
            'company_email' => $this->companyAccount->email ?? null,
            'company_phone' => $this->companyAccount->userDetail->phone ?? null,
            'business_type' => [
                'value' => $this->businessType->id ?? null,
                'label' => $this->businessType->name ?? null,
            ],
            'country' => $this->country,
            'province' => $this->province,
            'city' => $this->city,
            'bank_name' => $this->bank_name,
            'bank_account_name' => $this->bank_account_name,
            'bank_account_number' => $this->bank_account_number,
            'fee_event' => [
                'value' => $this->feeEvent->id ?? null,
                'label' => floor($this->feeEvent->value ?? null),
            ],
            'owner_name' => $this->user->userDetail->first_name .
                ($this->user->userDetail->middle_name ? ' ' . $this->user->userDetail->middle_name : '') .
                ($this->user->userDetail->last_name ? ' ' . $this->user->userDetail->last_name : ''),
            'owner_phone_number' => $this->user->userDetail->phone ?? null,
            'owner_email' => $this->user->email ?? null,
            'pic' => $this->pic,
            'pic_contact' => $this->pic_contact,
            'address' => $this->address,
            'image' => $this->image,
            'nib' => $this->nib,
            'business_license' => $this->business_license,
            'npwp' => $this->npwp,
            'deed_of_establishment' => $this->deed_of_establishment,
            'contract' => $this->contract,
            'bank_book' => $this->bank_book,
            'is_active' => $this->is_active,
            'approval' => $this->approval,
        ];
    }
}
