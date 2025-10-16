<?php

namespace App\Http\Resources\Public\Index;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ScanPublicDetailResource extends JsonResource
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
            'participants' => [
                'fullName' => $this->fullName,
                'email' => $this->email,
                'session' => $this->session_name,
                'class' => $this->class_name,
                'hexa' => $this->classes->hexa,
                'date' => Carbon::parse($this->session->date)->format('j F'),
                'time' => Carbon::parse($this->session->time)->format('H:i'),
                'due_time' => Carbon::parse($this->session->due_time)->format('H:i'),
                'code' => $this->code,
                'qr_code' => $this->qr_code,
            ],
        ];
    }
}
