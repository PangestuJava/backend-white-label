<?php

namespace App\Http\Resources\Admin\Index;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyResource extends JsonResource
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
            'company_name' => $this->name,
            'owner' => $this->user->userDetail->first_name .
                ($this->user->userDetail->middle_name ? ' ' . $this->user->userDetail->middle_name : '') .
                ($this->user->userDetail->last_name ? ' ' . $this->user->userDetail->last_name : ''),
            'business_type' => $this->businessType->name ?? null,
            'total_activity' => 0,
            'pic' => $this->pic,
            'country' => $this->country,
            'status' => $this->approval,
            'is_active' => $this->is_active,
        ];
    }
}
