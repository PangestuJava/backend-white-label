<?php

namespace App\Http\Resources\User\Index;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserTourTicketResource extends JsonResource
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
            'type' => $this->type,
            'name' => $this->name,
            'quota_domestic' => $this->quota_domestic,
            'quota_foreigner' => $this->quota_foreigner,
            'price_domestic' => (float) $this->price_domestic,
            'price_foreigner' => (float) $this->price_foreigner,
            'dp' => $this->dp,
            'min_purchase' => $this->min_purchase,
            'max_purchase' => $this->max_purchase,
            'description' => $this->description,
            'is_active' => $this->is_active,
        ];
    }
}
