<?php

namespace App\Http\Resources\Admin\Detail;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketTourDetailResource extends JsonResource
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
            // 'price_after_promo_domesticr' => $this->tourTicketOverview->first() ? (float) $this->tourTicketOverview->first()->price_after_promo_domestic : null,
            // 'price_after_promo_foreignerr' => $this->tourTicketOverview->first() ? (float) $this->tourTicketOverview->first()->price_after_promo_foreigner : null,
            'ticket_tour_promotion' => [
                'type' => $this->ticketTourPromotions->first()->type,
                'value' => intval($this->ticketTourPromotions->first()->value),
                'quota' => $this->ticketTourPromotions->first()->quota,
                'price_after_promo_domestic' => isset($this->tourTicketOverview->price_after_promo_domestic) ? (float) $this->tourTicketOverview->price_after_promo_domestic : null,
                'price_after_promo_foreigner' => isset($this->tourTicketOverview->price_after_promo_foreigner) ? (float) $this->tourTicketOverview->price_after_promo_foreigner : null,
                'date' => $this->ticketTourPromotions->first()->date,
                'due_date' => $this->ticketTourPromotions->first()->due_date,
            ],
            'min_purchase' => $this->min_purchase,
            'max_purchase' => $this->max_purchase,
            'dp' => intval($this->dp),
            'description' => $this->description,
        ];
    }
}
