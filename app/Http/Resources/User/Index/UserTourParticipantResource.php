<?php

namespace App\Http\Resources\User\Index;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserTourParticipantResource extends JsonResource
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
            'type' => $this->type,
            'price' => (float) $this->price,
            'price_before_promo' => (float) $this->price_before_promo,
            'price_after_promo' => (float) $this->price_after_promo,
            'tax' => $this->tax,
            'tax_value' => (float) $this->tax_value,
            'voucher' => $this->voucher,
            'price_voucher' => (float) $this->price_voucher,
            'code' => $this->code,
            'citizenship' => $this->citizenship,
            'identity' => $this->identity,
            'full_name' => $this->full_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'gender' => $this->gender,
            'birth_date' => $this->birth_date,
            'ticket' => $this->ticket,
            'date_booking' => Carbon::parse($this->date_booking)->format('Y-m-d'),
            'is_voucher' => $this->is_voucher,
            'is_checkout' => $this->is_checkout,
        ];
    }
}
