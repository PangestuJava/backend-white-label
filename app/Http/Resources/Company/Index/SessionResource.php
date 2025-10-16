<?php

namespace App\Http\Resources\Company\Index;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SessionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'class' => $this->whenLoaded('classes', function () {
                return [
                    'id' => $this->classes->id,
                    'name' => $this->classes->name,
                ];
            }),
            'description' => $this->description,
            'quota' => $this->quota,
            'available_quota' => $this->quotaHistories()->orderBy('created_at', 'desc')
                ->orderBy('id', 'desc')
                ->first()->remaining_quota,
            'price' => intval($this->price),
            'time' => Carbon::parse($this->time)->format('H:i'),
            'due_time' => Carbon::parse($this->due_time)->format('H:i'),
            'date' => Carbon::parse($this->date)->format('Y-m-d'),
            'is_active' => $this->is_active,
            'session_promotion' => $this->whenLoaded('sessionPromotion', function () {
                return [
                    'id' => $this->sessionPromotion->id,
                    'type' => $this->sessionPromotion->type,
                    'value' => intval($this->sessionPromotion->value),
                    'after_promo' => intval($this->sessionPromotion->after_promo),
                    'quota' => $this->sessionPromotion->quota,
                    'date' => $this->sessionPromotion->date,
                    'due_date' => $this->sessionPromotion->due_date,
                ];
            }),
        ];
    }
}
