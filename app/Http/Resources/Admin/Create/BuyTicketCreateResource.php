<?php

namespace App\Http\Resources\Admin\Create;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BuyTicketCreateResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'price' => $this->total_price,
            'channel' => $this->channel,
            'status' => $this->status,
        ];
    }
}
