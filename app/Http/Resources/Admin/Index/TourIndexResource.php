<?php

namespace App\Http\Resources\Admin\Index;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TourIndexResource extends JsonResource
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
            'status' => $this->is_active,
            'brand'  => [
                'value' => $this->brand_id,
                'name' => $this->brand->name,
            ],
            'images' => $this->mediaTours->map(function ($image) {
                return [
                    'value' => $image->id,
                    'label' => $image->image,
                ];
            }),
        ];
    }
}
