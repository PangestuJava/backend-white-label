<?php

namespace App\Http\Resources\User\Detail;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PricingDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $participants = $this->participants->groupBy('session_id');

        $tickets = $participants->map(function ($group) {
            $firstParticipant = $group->first();
            $total = $group->sum('price');
            $voucher = $firstParticipant->voucher;
            $promo = $firstParticipant->price_after_promo !== null ? round($firstParticipant->price_before_promo - $firstParticipant->price_after_promo) * $group->count() : null;

            return [
                'session' => $firstParticipant->session_name,
                'price' => round($firstParticipant->price_before_promo),
                'quantity' => $group->count(),
                'promo' => $promo,
                'total' => round($total),
                'voucher' => $voucher > 0 ? [
                    'name' => $firstParticipant->voucher_name,
                    'nominal' => round($voucher * $group->count()),
                ] : null,
            ];
        })->values()->all();

        $result = [
            'uuid' => $this->uuid,
            'total_price' => round($this->total_price) - round($this->total_voucher),
            'is_voucher' => $this->is_voucher,
            'code_voucher' => $this->eventVoucher->code ?? null,
            'tax' => $this->participants->first()->tax > 0 ? [
                'value' => $this->event->tax,
                'total' => round($this->total_tax),
            ] : null,
            'tickets' => $tickets,
        ];

        // MDR Fee hanya muncul jika total_price tidak nol
        if ($this->is_mdr_customer && $result['total_price'] != 0) {
            $result['mdr_fee'] = round($this->total_fee);
        }

        return $result;
    }
}
