<?php

namespace App\Http\Resources\Company\Index;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyProductResource extends JsonResource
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
            'category' => $this->productCategory->name,
            'name' => $this->name,
            'slug' => $this->slug,
            'price' => (float) $this->price,
            'status' => $this->status,
            'is_active' => $this->is_active,
        ];
    }
}
