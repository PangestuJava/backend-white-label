<?php

namespace App\Http\Resources\Company\Index;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketTourResource extends JsonResource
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
            'tour_name' =>  $this->tours ? $this->tours->name : null,
            'type' => $this->type,
            'name' => $this->name,
            'quota_domestic' => $this->quota_domestic,
            'quota_foreigner' => $this->quota_foreigner,
            'price_domestic' => (float) $this->price_domestic,
            'price_foreigner' => (float) $this->price_foreigner,
            'dp' => intval($this->dp),
            'ticket_tour_promotion' => $this->whenLoaded('tourTicketOverview', function () {
                $promotion = $this->ticketTourPromotions->first();
                return $promotion ? [
                    'id' => $promotion->id,
                    'type' => $promotion->type,
                    'value' => intval($promotion->value),
                    'quota' => $promotion->quota,
                    'price_after_promo_domestic' => isset($this->tourTicketOverview->price_after_promo_domestic) ? (float) $this->tourTicketOverview->price_after_promo_domestic : null,
                    'price_after_promo_foreigner' => isset($this->tourTicketOverview->price_after_promo_foreigner) ? (float) $this->tourTicketOverview->price_after_promo_foreigner : null,
                    'date' => $promotion->date,
                    'due_date' => $promotion->due_date,
                ] : null;
            }),
            // $this->ticketTourPromotions->first() ? (float) $this->ticketTourPromotions->first()->price_after_promo_domestic : null,
            'min_purchase' => $this->min_purchase,
            'max_purchase' => $this->max_purchase,
            'description' => $this->description,

        ];
    }
}
