<?php

namespace App\Http\Resources\User\Detail;

use Carbon\Carbon;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailTourParticipantResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $tour = Tour::where('slug', $this->tour->slug)->first();

        return [
            'brand' => $this->tour->brand->name,
            'type' => $this->type,
            'tour' => $this->tour->name,
            'date_booking' => Carbon::parse($this->date_booking)->translatedFormat('j F Y'),
            'total_ticket' => $this->total_ticket,
            'image' => optional($this->tour->mediaTours->first())->image,
            'is_identity' => $tour->is_identity,
            'is_birth_date' => $tour->is_birth_date,
            'is_gender' => $tour->is_gender,
            'tourParticipants' => $this->tourParticipants->map(function ($participant) use ($tour) {
                $participantData = [
                    'id' => $participant->id,
                    'type' => $participant->type,
                    'name' => $participant->full_name,
                    'phone' => $participant->phone,
                    'email' => $participant->email,
                    'citizenship' => $participant->citizenship,
                    'ticket' => $participant->ticket,
                    'date_booking' => $participant->date_booking,
                    'is_checkout' => $participant->is_checkout,
                ];

                // Hanya tambahkan field jika nilai is_identity, is_birth_date, atau is_gender pada tour bernilai true
                if ($tour->is_identity) {
                    $participantData['identity'] = $participant->identity;
                }
                if ($tour->is_birth_date) {
                    $participantData['birth_date'] = $participant->birth_date;
                }
                if ($tour->is_gender) {
                    $participantData['gender'] = $participant->gender;
                }

                return $participantData;
            }),
        ];
    }
}
