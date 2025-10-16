<?php

namespace App\Http\Resources\Admin\Index;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketTourPromotionResource extends JsonResource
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
            'tour_name' => $this->tours->name,
            'ticket_tour_name' => $this->ticketTour->name,
            'type' => $this->type,
            'value' => (float) $this->value,
            'price_before_promo_domestic' => (float) $this->price_before_promo_domestic,
            'price_before_promo_foreigner' => (float) $this->price_before_promo_foreigner,
            'price_after_promo_domestic' => (float) $this->price_after_promo_domestic,
            'price_after_promo_foreigner' => (float) $this->price_after_promo_foreigner,
            'quota' => $this->quota,
            'date' => $this->date,
            'due_date' => $this->due_date,
        ];
    }
}
