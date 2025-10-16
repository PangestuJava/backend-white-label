<?php

namespace App\Http\Resources\User\Detail;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderHistoryDetailEventResource extends JsonResource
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
                'date' => Carbon::parse($firstParticipant->session->date)->translatedFormat('F d, Y') . ' | ' . Carbon::parse($firstParticipant->session->time)->format('H:i') . ' - ' . Carbon::parse($firstParticipant->session->due_time)->format('H:i'),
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

        $status = optional($this->transactions)->status == 'unpaid';

        return [
            'uuid' => $this->uuid,
            'status' => $this->transactions->status,
            'order_name' => $this->participants->first()->fullName,
            'email' => $this->participants->first()->email,
            'event' => $this->event->name,
            'order_id' => $this->code_booking,
            'total_ticket' => $this->participants->count() . ' Ticket',
            'paid_at' => $status
                ? Carbon::parse($this->transactions->billing_due_date)->translatedFormat('F d, Y | H:i') . ' - ' . $this->transactions->channel
                : Carbon::parse($this->transactions->paid_at)->translatedFormat('F d, Y | H:i') . ' - ' . $this->transactions->channel,
            'tickets' => $tickets,
            'subtotal' => round($this->total_price) - round($this->total_voucher),
            'tax' => $this->participants->first()->tax > 0 ? [
                'value' => $this->event->tax,
                'total' => round($this->total_tax),
            ] : null,
            'service_fee' => ($this->is_mdr_customer ? round($this->total_fee) : 0) + round($this->total_pg),
            'total_payment' => round($this->total),
            'url' => $status ? optional($this->transactions)->url : null,
        ];
    }
}
