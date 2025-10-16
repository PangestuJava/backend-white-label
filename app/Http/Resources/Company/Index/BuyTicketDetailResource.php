<?php

namespace App\Http\Resources\Company\Index;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BuyTicketDetailResource extends JsonResource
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

        return [
            'uuid'  => $this->uuid,
            'session'  => [
                'id' => $this->session->id,
                'name' => $this->session->name,
            ],
            'class'  => [
                'id' => $this->classes->id,
                'name' => $this->classes->name,
            ],
            'name'  => $this->fullName,
            'email'  => $this->email,
            'phone'  => $this->phone,
            'price' => (float) $this->price,
            'date'  => $dateLabel,
            'date_booking' => $this->sessionPromotionView->date,
            'type'  => $this->is_free == 1 ? 'free' : 'cash',
        ];
    }
}
