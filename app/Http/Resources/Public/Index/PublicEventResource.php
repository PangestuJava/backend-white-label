<?php

namespace App\Http\Resources\Public\Index;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\SessionPromotionView;
use Illuminate\Http\Resources\Json\JsonResource;

class PublicEventResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $sessions = $this->classes->flatMap(function ($class) {
            return SessionPromotionView::where('class_id', $class->id)->get();
        });

        $isPromo = $sessions->contains(function ($session) {
            return $session->session_promotion_id !== null;
        });

        $lowestSession = $sessions->sortBy(fn($session) => $session->promotion_after_promo ?? $session->price)->first();

        return [
            'brand' => [
                'name' => $this->brand->name,
                'image' => $this->brand->image,
            ],
            'name' => $this->name,
            'slug' => $this->slug,
            'country' => $this->country,
            'city' => $this->city,
            'date' => $this->date,
            'due_date' => $this->due_date,
            'time' => Carbon::parse($this->time)->format('H:i'),
            'due_time' => Carbon::parse($this->due_time)->format('H:i'),
            'is_promo' => $isPromo,
            'price' => [
                'price' => (float) optional($lowestSession)->price,
                'after_promo' => optional($lowestSession)->promotion_after_promo !== null
                    ? (float) $lowestSession->promotion_after_promo
                    : null,
            ],
            'image' => $this->mediaEvents->pluck('image')->first(),
        ];
    }
}
