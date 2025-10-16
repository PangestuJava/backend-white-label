<?php

namespace App\Http\Resources\Public\Index;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PublicTicketTourResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->ticket_tour_id,
            'name' => $this->ticket_name,
            'type' => $this->ticket_type,
            'description' => $this->ticket_description,
            'price_domestic' => (float) $this->ticket_price_domestic,
            'quota_domestic' => $this->ticket_quota_domestic,
            'price_foreigner' => (float) $this->ticket_price_foreigner,
            'quota_foreigner' => $this->ticket_quota_foreigner,
            'date' => $this->date,
            'min_purchase' => $this->ticket_min_purchase,
            'max_purchase' => $this->ticket_max_purchase,
            'is_active' => $this->ticket_is_active,
            "price_before_promo_domestic" => $this->price_before_promo_domestic,
            "price_before_promo_foreigner" => $this->price_before_promo_foreigner,
            "price_after_promo_domestic" => $this->price_after_promo_domestic,
            "price_after_promo_foreigner" => $this->price_after_promo_foreigner,
        ];
    }
}
