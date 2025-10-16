<?php

namespace App\Http\Resources\Admin\Index;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TourVoucherResource extends JsonResource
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
            'tour_id' => $this->tour_id,
            'name' => $this->name,
            'type' => $this->type,
            'code' => $this->code,
            'value' => $this->value,
            'quota' => $this->quota,
            'date' => $this->date,
            'due_date' => $this->due_date,
            'tours' => $this->tourVoucherTickets->map(function ($tourVoucherTicket) {
                return [
                    'value' => $tourVoucherTicket->tour_id,
                    'label' => $tourVoucherTicket->tour->name,
                ];
            })->toArray(),
        ];
    }
}
