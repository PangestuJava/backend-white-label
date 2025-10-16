<?php

namespace App\Http\Resources\User\Index;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserTourTransactionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        if ($this->type === 'group') {
            $firstParticipantCitizenship = $this->whenLoaded('tourParticipants', function () {
                return $this->tourParticipants->first()?->citizenship;
            });

            // Jumlah peserta domestic dan foreign, termasuk yang citizenship-nya null
            $participantCountDomestic = $this->whenLoaded('tourParticipants', function () use ($firstParticipantCitizenship) {
                return $this->tourParticipants
                    ->filter(function ($participant) use ($firstParticipantCitizenship) {
                        return $participant->citizenship === 'ID_Indonesia' ||
                            ($participant->citizenship === null && $firstParticipantCitizenship === 'ID_Indonesia');
                    })->count();
            }, 0);

            $participantCountForeign = $this->whenLoaded('tourParticipants', function () use ($firstParticipantCitizenship) {
                return $this->tourParticipants
                    ->filter(function ($participant) use ($firstParticipantCitizenship) {
                        return $participant->citizenship !== 'ID_Indonesia' && $participant->citizenship !== null ||
                            ($participant->citizenship === null && $firstParticipantCitizenship !== 'ID_Indonesia');
                    })->count();
            }, 0);
        } else {
            // type single
            $participantCountDomestic = $this->whenLoaded('tourParticipants', function () {
                return $this->tourParticipants->where('citizenship', 'ID_Indonesia')->count();
            }, 0);

            $participantCountForeign = $this->whenLoaded('tourParticipants', function () {
                return $this->tourParticipants->where('citizenship', '!=', 'ID_Indonesia')->count();
            }, 0);
        }

        $totalDomestic = $this->whenLoaded('tourParticipants', function () {
            return $this->tourParticipants
                ->where('citizenship', 'ID_Indonesia')
                ->sum(function ($participant) {
                    return $participant->price_after_promo ?: $participant->price_before_promo;
                });
        }, 0.0);

        $totalForeigner = $this->whenLoaded('tourParticipants', function () {
            return $this->tourParticipants
                ->where('citizenship', '!=', 'ID_Indonesia')
                ->sum(function ($participant) {
                    return $participant->price_after_promo ?: $participant->price_before_promo;
                });
        }, 0.0);

        // Harga satuan untuk domestic dengan dan tanpa promo
        $priceDomesticBeforePromo = $this->whenLoaded('tourParticipants', function () use ($participantCountDomestic) {
            return $participantCountDomestic > 0
                ? round($this->tourParticipants->where('citizenship', 'ID_Indonesia')->avg('price_before_promo'),  2)
                : 0.0;
        });

        $priceDomesticAfterPromo = $this->whenLoaded('tourParticipants', function () use ($participantCountDomestic) {
            return $participantCountDomestic > 0
                ? round($this->tourParticipants->where('citizenship', 'ID_Indonesia')->avg('price_after_promo'), 2)
                : 0.0;
        });

        // Harga satuan untuk foreigner dengan dan tanpa promo
        $priceForeignerBeforePromo = $this->whenLoaded('tourParticipants', function () use ($participantCountForeign) {
            return $participantCountForeign > 0
                ? round($this->tourParticipants->where('citizenship', '!=', 'ID_Indonesia')->avg('price_before_promo'), 2)
                : 0.0;
        });

        $priceForeignerAfterPromo = $this->whenLoaded('tourParticipants', function () use ($participantCountForeign) {
            return $participantCountForeign > 0
                ? round($this->tourParticipants->where('citizenship', '!=', 'ID_Indonesia')->avg('price_after_promo'), 2)
                : 0.0;
        });


        $totalVoucherAmount = $this->is_voucher
            ? $this->whenLoaded('tourParticipants', function () {
                return $this->tourParticipants->sum('voucher');
            }, 0.0)
            : 0.0;

        if ($this->type == 'group') {
            $priceDomesticBeforePromo = $participantCountDomestic > 0 ? $priceDomesticBeforePromo / $participantCountDomestic : 0;
            $priceForeignerBeforePromo = $participantCountForeign > 0 ? $priceForeignerBeforePromo / $participantCountForeign : 0;

            $priceDomesticAfterPromo = $participantCountDomestic > 0 ? $priceDomesticAfterPromo / $participantCountDomestic : 0;
            $priceForeignerAfterPromo = $participantCountForeign > 0 ? $priceForeignerAfterPromo / $participantCountForeign : 0;
        }

        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'type' => $this->type,
            'code_booking' => $this->code_booking,
            'total_ticket' => $this->total_ticket,
            'domestic' => [
                'participant' => $participantCountDomestic,
                'price_before_promo' => (float) $priceDomesticBeforePromo,
                'price_after_promo' => (float) $priceDomesticAfterPromo,
                'total_price' => (float) $totalDomestic,
            ],
            'foreigner' => [
                'participant' => $participantCountForeign,
                'price_before_promo' => (float) $priceForeignerBeforePromo,
                'price_after_promo' => (float) $priceForeignerAfterPromo,
                'total_price' => (float) $totalForeigner,
            ],
            'tax' => [
                'value' => $this->tour->first()->tax ?? null,
                'nominal' => (float) $this->total_tax,
            ],
            'voucher' =>
            $this->whenLoaded('tourVoucher', function () {
                return [
                    'name' => $this->tourVoucher->name,
                    'type' => $this->tourVoucher->type,
                    'code' => $this->tourVoucher->code,
                    'value' => $this->tourVoucher->value,
                    'nominal' => (float) $this->promo,
                ];
            }),
            'total_price' => (float) $this->total_price,
            'is_voucher' => (int) $this->is_voucher,
            'is_checkout' => (int) $this->is_checkout,
            'tour' => [
                'manager' => $this->tour->brand->name,
                'name' => $this->ticketTour->name,
                'date_booking' => $this->date_booking ? Carbon::parse($this->date_booking)->translatedFormat('j F Y')
                    : ($this->tourParticipants->first()?->date_booking ? Carbon::parse($this->tourParticipants->first()->date_booking)->translatedFormat('j F Y')
                        : null),
                'image' => $this->tour->mediaTours->first()?->image
            ],
            // 'total_voucher' => (float) $totalVoucherAmount,
            // 'tour_participants' => UserTourParticipantResource::collection($this->whenLoaded('tourParticipants')),
            // 'ticket_tour' => new UserTourTicketResource($this->whenLoaded('ticketTour')),
            'transaction' => $this->whenLoaded('transaction', function () {
                return [
                    'id' => $this->transaction->id,
                    'uuid' => $this->transaction->uuid,
                    'source_type' => $this->transaction->source_type,
                    'type' => $this->transaction->type,
                    'status' => $this->transaction->status,
                    'transaction_number' => $this->transaction->transaction_number,
                    'billing_notes' => $this->transaction->billing_notes,
                    'channel' => $this->transaction->channel,
                    'total_price' => (float) $this->transaction->total_price,
                    'url' => $this->transaction->url,
                    'payment_date' => $this->updated_at,
                    'payment_time' => Carbon::parse($this->updated_at)->translatedFormat('H:i')
                ];
            }),
        ];
    }
}
