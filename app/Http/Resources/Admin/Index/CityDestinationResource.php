<?php

namespace App\Http\Resources\Admin\Index;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CityDestinationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'country' => $this->country,
            'city' => $this->name,
            'hexa' => $this->hexa,
            'description' => $this->description,
            'image' => $this->image,
        ];
    }
}
