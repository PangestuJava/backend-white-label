<?php

namespace App\Http\Resources\User\Detail;

use Carbon\Carbon;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailTourInvoiceResource extends JsonResource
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
                    'tour' => $this->tour->name,
                    'qty' => $participants->sum('ticket'),
                    'unit_price' => floor($participants->sum('price_before_promo')) / $participants->sum('ticket'),
                    'price' => floor($participants->sum('price_before_promo'))
                ]
            ];
        });

        $svgString = QrCode::size(175)->format('svg')->generate($this->code_booking);

        return [
            'invoice' => 'INV-' . $this->code_booking,
            'company_name' => 'PT. BEST',
            'npwp' => 'INV-' . '121238127361253',
            'email_company' => 'safarfriendly@sofyancorp.com',
            'phone_company' => '085283213828',
            'address' => 'jalan ....',
            'order_date' => Carbon::parse($this->transaction->created_at)->translatedFormat('d F Y, H:i'),
            'order_number' => $this->transaction->transaction_number,
            'payment_method' => $this->transaction->channel ?? '-',
            'payment_status' => $this->transaction->status,
            'name' => $this->tourParticipants->first()->full_name,
            'email' => $this->tourParticipants->first()->email,
            'phone' => $this->tourParticipants->first()->phone,
            'brand' => $this->tour->brand->name,
            'address' => $this->tour->brand->address,
            'date_departure' => Carbon::parse($this->date_booking)->format('d M Y'),
            'day_duration' => $this->tour->day_duration,
            'hour_duration' => $this->tour->hour_duration == 0 ? null : $this->tour->hour_duration,
            'pricing_details' => $pricingDetails,
            'value' => $this->tourParticipants->first()->tax,
            'total_tax' => floor($this->total_tax),
            'discount'  => floor($this->tourParticipants->sum('price_before_promo') - $this->tourParticipants->sum('price_after_promo')) === floor($this->tourParticipants->sum('price_before_promo')) ? null : floor($this->tourParticipants->sum('price_before_promo') - $this->tourParticipants->sum('price_after_promo')),
            'voucher'  => floor($this->promo) == 0 ? null : floor($this->promo),
            'total_price'  => floor($this->total_price),
            'qr'  => base64_encode($svgString)
        ];
    }
}
