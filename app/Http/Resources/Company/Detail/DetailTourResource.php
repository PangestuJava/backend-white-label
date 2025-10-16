<?php

namespace App\Http\Resources\Company\Detail;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailTourResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid'  => $this->uuid,
            'name'  => $this->name,
            'merchant'  => $this->merchant,
            'client_key'  => $this->client_key,
            'server_key'  => $this->server_key,
            'slug'  => $this->slug,
            'contact'  => $this->contact,
            'country'  => $this->country,
            'city'  => $this->city,
            'description'  => $this->description,
            'booking_minimum' => $this->booking_minimum,
            'active_period' => $this->active_period,
            'day_duration' => $this->day_duration,
            'hour_duration' => $this->hour_duration,
            'tax' => $this->tax,
            'url_maps' => $this->url_maps,
            'detail_meeting_point' => $this->detail_meeting_point,
            'is_identity' => $this->is_identity,
            'is_birth_date' => $this->is_birth_date,
            'is_gender' => $this->is_gender,
            'brand'  => [
                'value' => $this->brand_id,
                'label' => $this->brand->name,
            ],
            'tour_types' => $this->tourTypes->map(function ($tourType) {
                return [
                    'value' => $tourType->id,
                    'label' => $tourType->name,
                ];
            }),
            'users' => $this->users->map(function ($user) {
                return [
                    'value' => $user->id,
                    'label' => $user->email,
                ];
            }),
            'images' => $this->mediaTours->map(function ($image) {
                return [
                    'value' => $image->id,
                    'label' => $image->image,
                ];
            }),
            'available_days' => json_decode($this->available_days, true),
            'rundowns' => $this->rundowns->map(function ($rundown) {
                return [
                    'id' => $rundown->id,
                    'days' => $rundown->days,
                    'name' => $rundown->name,
                    'time' => Carbon::parse($rundown->time)->format('H:i'),
                    'due_time' => Carbon::parse($rundown->due_time)->format('H:i'),
                    'description' => $rundown->description,
                ];
            }),
        ];
    }
}
