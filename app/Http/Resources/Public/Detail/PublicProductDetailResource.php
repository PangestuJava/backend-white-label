<?php

namespace App\Http\Resources\Public\Detail;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Admin\Index\MediaProductResource;

class PublicProductDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'category' => $this->productCategory->name,
            'email' => $this->company->companyAccount->email ?? null,
            'pic_contact' => $this->company->pic_contact,
            'address' => $this->company->address,
            'name' => $this->name,
            'price' => (float) $this->price,
            'description' => $this->description,
            'images' => MediaProductResource::collection($this->whenLoaded('mediaProduct')),
            'link' => 'https://api.whatsapp.com/send/?phone=62' . ltrim($this->company->pic_contact, '0'),
        ];
    }
}
