<?php

namespace App\Http\Resources\User\Index;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderHistoryTourResource extends JsonResource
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
            'tour' => [
                'name'  => $this->tour->name,
                'image'  => $this->tour->mediaTours->first()->image ?? null,
            ],
            'status' => optional($this->transaction)->status,
            'price' => intval(optional($this->transaction)->total_price),
            'date_order' => optional($this->transaction)->created_at ? Carbon::parse($this->transaction->created_at)->translatedFormat('D, d M Y') : null,
        ];
    }
}
