<?php

namespace App\Http\Resources\Admin\Create;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketTourCreateResource extends JsonResource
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
            'tour_name' =>  $this->tours ? $this->tours->name : null,
            'type' => $this->type,
            'name' => $this->name,
            'quota_domestic' => $this->quota_domestic,
            'quota_foreigner' => $this->quota_foreigner,
            'price_domestic' => $this->price_domestic,
            'price_foreigner' => $this->price_foreigner,
            'min_purchase' => $this->min_purchase,
            'max_purchase' => $this->max_purchase,
            'dp' => intval($this->dp),
            'description' => $this->description,
        ];
    }
}
