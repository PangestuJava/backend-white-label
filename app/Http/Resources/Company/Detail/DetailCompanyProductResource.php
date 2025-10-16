<?php

namespace App\Http\Resources\Company\Detail;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Admin\Index\MediaProductResource;

class DetailCompanyProductResource extends JsonResource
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
            'category' => [
                'value' => $this->productCategory->id,
                'label' => $this->productCategory->name
            ],
            'name' => $this->name,
            'price' => (float) $this->price,
            'description' => $this->description,
            'status' => $this->status,
            'is_active' => $this->is_active,
            'images' => MediaProductResource::collection($this->whenLoaded('mediaProduct')),
        ];
    }
}
