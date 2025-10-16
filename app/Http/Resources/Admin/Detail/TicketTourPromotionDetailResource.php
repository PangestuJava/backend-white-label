<?php

namespace App\Http\Resources\Admin\Detail;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketTourPromotionDetailResource extends JsonResource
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
            'quota' => $this->quota,
            'date' => $this->date,
            'due_date' => $this->due_date,
        ];
    }
}