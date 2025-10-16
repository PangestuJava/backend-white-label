<?php

namespace App\Http\Resources\Admin\Index;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WithdrawResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'company_uuid' => $this->uuid,
            'name' => $this->name,
            'status' => $this->withdraws->isEmpty() ? '-' : $this->withdraws->first()->status,
        ];
    }
}
