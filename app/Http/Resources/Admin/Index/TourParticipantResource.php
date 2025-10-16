<?php

namespace App\Http\Resources\Admin\Index;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TourParticipantResource extends JsonResource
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
            'booking_code' => $this->code_booking,
            'name' => $this->tourParticipants->first()->full_name,
            'booking_status' => $this->booking_status,
            'email' => $this->tourParticipants->first()->email,
            'phone' => $this->tourParticipants->first()->phone,
            'ticketTour' => $this->ticketTour->name,
            'total_ticket' => $this->total_ticket,
            'dapature_date' => $this->date_booking,
            'return_date' => Carbon::parse($this->date_booking)->addDays($this->tour->day_duration)->toIso8601String(),
            'price' => floor($this->total_before_promo),
            'tax' => floor($this->total_tax) == 0 ? null : floor($this->total_tax),
            'voucher' => $this->tourVoucher->name ?? null,
            'discount' => floor($this->promo) == 0 ? null : floor($this->promo),
            'promo' => $this->total_before_promo - $this->total_after_promo === floor($this->total_before_promo) ? null : $this->total_before_promo - $this->total_after_promo,
            'total_payment' => floor($this->total_price),
            'platform_fee' => null,
            'payment_method' => $this->transaction->channel,
            'paid_on' => $this->transaction->updated_at,
        ];
    }
}
