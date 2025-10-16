<?php

namespace App\Http\Resources\Admin\Index;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BannerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "uuid" => $this->uuid,
            "title" => $this->title,
            "description" => $this->description,
            "image" => $this->image,
            "is_active" => $this->is_active,
            "url" => $this->url,
        ];
    }
}
