<?php

namespace App\Http\Resources\Company\Index;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyParticipantResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // Mendapatkan instance dari kelas terkait
        $class = $this->classes;

        // Mendapatkan map tanggal ke label "Day X"
        $dateLabels = $class->getSessionDatesWithLabels();

        // Mendapatkan tanggal sesi dari properti terkait
        $sessionDate = $this->session->date;

        // Mendapatkan label "Day X" dari map, atau gunakan tanggal aslinya jika tidak ditemukan
        $dateLabel = $dateLabels->get(Carbon::parse($sessionDate)->format('Y-m-d'), $sessionDate);

        $url = config('app.urlFrontEnd') . '/et/' . base64_encode($this->eventTransaction->uuid . '/' . $this->code) . '/share';

        return [
            'uuid'  => $this->uuid,
            'code_ticket' => $this->code,
            'code_booking' => $this->eventTransaction->code_booking,
            'domicile'  => $this->domicile,
            'name'  => $this->fullName,
            'phone'  => $this->phone,
            'email'  => $this->email,
            'session_name' => $this->session_name,
            'ticket_type'  => $this->class_name,
            'date'  => $dateLabel, // Mengganti nilai date dengan label "Day X"
            'voucher_name' => $this->voucher_name,
            'price'  => round($this->price_before_promo),
            'promo' => $this->price_after_promo !== null ? round($this->price_before_promo - $this->price_after_promo) : 0,
            'discount' => round($this->voucher),
            'ppn' => $this->tax !== 0 ? [
                'value' => round($this->tax),
                'total_tax' => round($this->tax_value),
            ] : null,
            'platform_fee' => $this->is_mdr_customer ? round($this->fee) : 0,
            'pg_fee' => round($this->pg_fee),
            'total_payment' => round($this->total),
            'platform_fee_payment' => round($this->fee),
            'pg_fee_payment' => round($this->pg_fee),
            'total_income' => round($this->total - $this->pg_fee - $this->fee),
            'payment_method'  => $this->eventTransaction->transactions->channel,
            'url'  => $url,
            'check_in'  => $this->check_in ? Carbon::parse($this->check_in)->format('Y-m-d H:i') : null,
            'created_at'  => Carbon::parse($this->eventTransaction->transactions->paid_at)->format('Y-m-d H:i'),
            'is_mdr_customer' => $this->is_mdr_customer,
            'deleted_at' => $this->deleted_at,
        ];
    }
}
