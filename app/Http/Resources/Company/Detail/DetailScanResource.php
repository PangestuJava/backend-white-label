<?php

namespace App\Http\Resources\Company\Detail;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailScanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->eventTransaction->uuid,
            'code' => $this->code,
            'event' => $this->event->name,
            'name' => $this->fullName,
            'email' => $this->email,
            'classes' => $this->classes->name,
            'session' => $this->session->name,
            'time' => Carbon::parse($this->session->time)->format('H:i'),
            'due_time' => Carbon::parse($this->session->due_time)->format('H:i'),
            'hexa' => $this->check_in === null ? $this->classes->hexa : '#ff0000',
            'is_checkin' => $this->check_in === null ? false : true,
        ];
    }
}
