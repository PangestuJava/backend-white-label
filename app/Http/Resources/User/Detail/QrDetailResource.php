<?php

namespace App\Http\Resources\User\Detail;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QrDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'image' => optional($this->event->mediaEvents->first())->image ?? null,
            'event' => $this->event->name,
            'location' => $this->event->name_maps,
            'participants' => $this->participants->map(function ($participant) {
                return [
                    'id' => $participant->id,
                    'fullName' => $participant->fullName,
                    'email' => $participant->email,
                    'session' => $participant->session_name,
                    'class' => $participant->class_name,
                    'hexa' => $participant->classes->hexa,
                    'date' => Carbon::parse($participant->session->date)->format('j F'),
                    'time' => Carbon::parse($participant->session->time)->format('H:i'),
                    'due_time' => Carbon::parse($participant->session->due_time)->format('H:i'),
                    'code' => $participant->code,
                    'qr_code' => $participant->qr_code,
                ];
            }),
        ];
    }
}
