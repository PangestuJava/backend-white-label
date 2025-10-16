<?php

namespace App\Http\Resources\User\Detail;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailTicketResource extends JsonResource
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
            "type" => $this->type,
            "price" => $this->price,
            "price_before_promo" => $this->price_before_promo,
            "price_after_promo" => $this->price_after_promo,
            "tax" => $this->tax,
            "tax_value" => $this->tax_value,
            "voucher" => $this->voucher,
            "price_voucher" => $this->price_voucher,
            "code" => $this->code,
            "citizenship" => $this->citizenship,
            "identity" => $this->identity,
            "full_name" => $this->full_name,
            "email" => $this->email,
            "phone" => $this->phone,
            "gender" => $this->gender,
            "birth_date" => $this->birth_date,
            "ticket" => $this->ticket,
            "date_booking" => $this->date_booking,
            "is_checkout" => $this->is_checkout,
        ];
    }
}
