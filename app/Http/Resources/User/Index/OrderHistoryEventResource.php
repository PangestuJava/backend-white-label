<?php

namespace App\Http\Resources\User\Index;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderHistoryEventResource extends JsonResource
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
            'event' => [
                'name'  => $this->event->name,
                'image'  => $this->event->mediaEvents->first()->image ?? null,
            ],
            'status' => optional($this->transactions)->status,
            'price' => round(optional($this->transactions)->total_price),
            'total_ticket' => $this->participants->count() . ' Ticket',
            'date_order' => optional($this->transactions)->status == 'unpaid'
                ? Carbon::parse($this->transactions->billing_due_date)->translatedFormat('D, d M Y')
                : Carbon::parse($this->transactions->paid_at)->translatedFormat('D, d M Y')
        ];
    }
}
