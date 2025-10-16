<?php

namespace App\Http\Resources\User\Detail;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderGroupWaitingPaymentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $paymentType = $this->channelSetting->payment_type;
        $responseData = $this->transactions->response ?? []; // Ambil response yang sudah disimpan di DB

        $baseData = [
            'uuid' => $this->uuid,
            'event' => $this->event->name,
            'code_booking' => $this->code_booking,
            'status' => $this->transactions->status,
            'payment_type' => $paymentType,
            'channel_name' => $this->channelSetting->name,
            'total_amount' => round($this->transactions->total_price),
            'date' => $this->transactions->billing_date,
            'due_date' => $this->transactions->billing_due_date,
            'image' => $this->channelSetting->image,
        ];

        // Cek jika response tidak kosong dan memiliki data yang dibutuhkan
        if ($paymentType === 'bank_transfer' && $this->channelSetting->name === 'Permata') {
            $baseData['va_number'] = $responseData['permata_va_number'];
        } elseif ($paymentType === 'bank_transfer' && $this->channelSetting->name === 'Mandiri') {
            $baseData['biller_code'] = $responseData['biller_code'];
            $baseData['bill_key'] = $responseData['bill_key'];
        } elseif ($paymentType === 'bank_transfer') {
            $baseData['va_number'] = $responseData['va_numbers'][0]['va_number'];
        } elseif ($paymentType === 'qr' && $this->channelSetting->name === 'QRIS' || $paymentType === 'e_wallet' && $this->channelSetting->name === 'GoPay') {
            $baseData['qr_code'] = $responseData['actions'][0]['url'];
            $baseData['deep_link'] = $responseData['actions'][1]['url'];
        }

        return $baseData;
    }
}
