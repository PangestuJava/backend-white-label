<?php

namespace App\Http\Resources\Admin\Detail;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderAdminBuyTicketDetailResource extends JsonResource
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
            'uuid' => $this->uuid,
            // 'code_booking' => $this->code_booking,
            'total_price' => (float) $this->total_price,
            'total_after_promo' => $this->total_after_promo == 0 ? null : (float) $this->total_after_promo,
            'promo' => $this->promo == 0 ? null : (float) $this->promo,
            'is_free' => $this->participants[0]->is_free,
            // 'is_checkout' => $this->is_checkout,
            'participants' => $this->participants ? $this->participants->map(function ($participant) {
                return [
                    'id' => $participant->id,
                    'class_id' => $participant->class_id,
                    'session_id' => $participant->session_id,
                    'fullName' => $participant->fullName,
                    'email' => $participant->email,
                    'phone' => $participant->phone,
                    'price' => (float) ($participant->sessionPromotionView->promotion_after_promo ?? $participant->sessionPromotionView->price),
                    'date_booking' => $participant->sessionPromotionView->date,
                    'is_free' => $participant->is_free,
                    'is_checkout' => $participant->is_checkout,
                ];
            }) : [],
        ];
    }
}
