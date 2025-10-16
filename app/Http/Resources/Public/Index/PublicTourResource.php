<?php

namespace App\Http\Resources\Public\Index;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PublicTourResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'slug' => $this->slug,
            'name' => $this->name,
            'contact' => $this->contact,
            'description' => $this->description,
            "country" => $this->country,
            "city" => $this->city,
            "tax" => $this->tax,
            "active_period" => $this->active_period,
            "available_days" => $this->available_days,
            "booking_minimum" => $this->booking_minimum,
            "day_duration" => $this->day_duration,
            "hour_duration" => $this->hour_duration,
            "url_maps" => $this->url_maps,
            "detail_meeting_point" => $this->detail_meeting_point,
            "is_identity" => $this->is_identity,
            "is_birth_date" => $this->is_birth_date,
            "is_gender" => $this->is_gender,
            "is_active" => $this->is_active,
            "rundowns" => $this->rundowns->map(function ($rundown) {
                return [
                    'id' => $rundown->id,
                    'days' => $rundown->days,
                    'name' => $rundown->name,
                    'time' => Carbon::parse($rundown->time)->format('H:i'),
                    'due_time' => Carbon::parse($rundown->due_time)->format('H:i'),
                    'description' => $rundown->description,
                ];
            }),
            'media' => $this->mediaTours->map(function ($mediaTour) {
                return [
                    'id' => $mediaTour->id,
                    'image' => $mediaTour->image,
                ];
            })
        ];
    }
}
