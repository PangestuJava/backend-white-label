<?php

namespace App\Http\Resources\User\Detail;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetAllParticipantResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $event = Event::where('slug', $this->event->slug)->first();

        $resource = [
            'id' => $this->id,
            'session_name' => $this->session_name,
            'fullName' => $this->fullName,
            'email' => $this->email,
            'country_code' => $this->country_code,
            'phone' => $this->phone,
        ];

        if ($event->is_domicile) {
            $resource['domicile'] = $this->domicile;
        }

        return $resource;
    }
}
