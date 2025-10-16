<?php

namespace App\Http\Resources\User\Detail;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderHistoryDetailTourResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // Kelompokkan peserta berdasarkan citizenship
        $groupedByCitizenship = $this->tourParticipants->groupBy('citizenship');

        // Hitung total harga tiket untuk masing-masing grup (domestic dan foreigner)
        $pricingDetails = $groupedByCitizenship->mapWithKeys(function ($participants, $citizenship) {
            // Tentukan type berdasarkan citizenship (misalnya 'ID_Indonesia' menjadi 'domestic', lainnya 'foreigner')
            $type = ($citizenship === 'ID_Indonesia') ? 'domestic' : 'foreigner';

            return [
                $type => [  // Menggunakan 'domestic' dan 'foreigner' sebagai key
                    'total_qty' => $this->total_ticket,
                    'qty' => $participants->sum('ticket'),
                    'unit_price' => floor($participants->sum('price_before_promo')) / $participants->sum('ticket'),
                    'price' => floor($participants->sum('price_before_promo'))
                ]
            ];
        });

        return [
            'slug'  => $this->tour->name,
            'uuid'  => $this->uuid,
            'order' => $this->transaction->transaction_number,
            'order_date' => Carbon::parse($this->transaction->created_at)->translatedFormat('D, d M Y, H:i'),
            'status'  => $this->transaction->status,
            'tour' => $this->tour->name,
            'booker' => $this->tourParticipants->first()->full_name,
            'ticket_detail' => $pricingDetails,
            'day_duration' => $this->tour->day_duration,
            'hour_duration' => $this->tour->hour_duration === 0 ? null : $this->tour->hour_duration,
            'date_departure' => optional($this->date_booking) ? Carbon::parse($this->date_booking)->translatedFormat('d F Y') : null,
            'total_price'  => floor($this->tourParticipants->sum('price_before_promo')),
            'value' => $this->tourParticipants->first()->tax,
            'total_tax' => floor($this->total_tax),
            'discount'  => floor($this->tourParticipants->sum('price_before_promo') - $this->tourParticipants->sum('price_after_promo')) === floor($this->tourParticipants->sum('price_before_promo')) ? null : floor($this->tourParticipants->sum('price_before_promo') - $this->tourParticipants->sum('price_after_promo')),
            'voucher'  => floor($this->promo) == 0 ? null : floor($this->promo),
            'total_payment'  => floor($this->total_price),
            'payment_url'  => $this->transaction->url
        ];
    }
}
