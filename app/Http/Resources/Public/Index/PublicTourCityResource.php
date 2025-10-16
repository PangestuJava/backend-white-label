<?php

namespace App\Http\Resources\Public\Index;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PublicTourCityResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return [
            'uuid' => $this->uuid,
            'slug' => $this->slug,
            'brand' => $this->brand->name,
            'city' => $this->city,
            'name' => $this->name,
            'price' => $this->ticketTourHasQuotas->isNotEmpty()
                ? (float) $this->ticketTourHasQuotas->min('price_domestic')
                : null,
            'image' => $this->mediaTours->first()->image,
        ];
    }
}
