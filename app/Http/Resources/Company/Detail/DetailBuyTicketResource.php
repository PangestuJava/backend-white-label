<?php

namespace App\Http\Resources\Company\Detail;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailBuyTicketResource extends JsonResource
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
            'price' => (float) $this->price,
            'class_id' => $this->classes->id,
            'session_id' => $this->sessionPromotionView->session_id,
            'session_name' => $this->sessionPromotionView->name,
            'fullName' => $this->fullName,
            'email' => $this->email,
            'phone' => $this->phone,
            'date' => $this->sessionPromotionView->date,
        ];
    }
}
