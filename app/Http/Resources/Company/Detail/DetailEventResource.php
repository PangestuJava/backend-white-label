<?php

namespace App\Http\Resources\Company\Detail;

use Carbon\Carbon;
use App\Models\UserEvent;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailEventResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $userEvents = UserEvent::where('event_id', $this->id)->with('user')->get();

        $filteredUserEvents = $userEvents->filter(function ($userEvent) {
            return $userEvent->user_id !== 1 && $userEvent->user_id !== 433 && $userEvent->user_id !== auth()->id();
        });

        $adminData = $filteredUserEvents->map(function ($userEvent) {
            return [
                'value' => $userEvent->user_id,
                'label' => $userEvent->user ? $userEvent->user->email : 'N/A',
            ];
        });

        $images = $this->mediaEvents->map(function ($mediaEvent) {
            return [
                'value' => $mediaEvent->uuid,
                'label' => $mediaEvent->image,
            ];
        });

        return [
            'uuid' => $this->uuid,
            'brand_id' => [
                'value' => $this->brand_id,
                'label' => $this->brand->name,
            ],
            'admin' => $adminData->values(),
            'images' => $images,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'terms' => $this->terms ?? '',
            'contact' => $this->contact,
            'name_maps' => $this->name_maps,
            'url_maps' => $this->url_maps,
            'tax' => $this->tax,
            'country' => $this->country,
            'city' => $this->city,
            'time' => Carbon::parse($this->time)->format('H:i'),
            'due_time' => Carbon::parse($this->due_time)->format('H:i'),
            'date' => $this->date,
            'due_date' => $this->due_date,
            'status' => $this->is_active,
            'is_domicile' => $this->is_domicile,
            'is_mdr_customer' => $this->is_mdr_customer,
        ];
    }
}
