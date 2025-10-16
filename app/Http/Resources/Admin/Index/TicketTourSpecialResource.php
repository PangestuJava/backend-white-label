<?php

namespace App\Http\Resources\Admin\Index;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketTourSpecialResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "tour_id" => $this->tour_id,
            "ticket_tour_id" => $this->ticket_tour_id,
            "quota_domestic" => $this->quota_domestic,
            "quota_foreigner" => $this->quota_foreigner,
            "price_domestic" => (float) $this->price_domestic,
            "price_foreigner" => (float) $this->price_foreigner,
            'price_after_promo_domestic' => isset($this->tourTicketOverview->price_after_promo_domestic) ? (float) $this->tourTicketOverview->price_after_promo_domestic : null,
            'price_after_promo_foreigner' => isset($this->tourTicketOverview->price_after_promo_foreigner) ? (float) $this->tourTicketOverview->price_after_promo_foreigner : null,
            "special_quota_domestic" => $this->special_quota_domestic,
            "special_quota_foreigner" => $this->special_quota_foreigner,
            "special_price_domestic" => $this->special_price_domestic,
            "special_price_foreigner" => $this->special_price_foreigner,
            "date" => $this->date,
        ];
    }
}
