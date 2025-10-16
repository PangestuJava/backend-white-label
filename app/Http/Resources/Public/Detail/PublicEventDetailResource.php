<?php

namespace App\Http\Resources\Public\Detail;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Http\Resources\Json\JsonResource;

class PublicEventDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $images = $this->mediaEvents->pluck('image')->toArray();

        $url = env('FRONTEND_URL') . '/events/' . $this->slug;

        $svgString = QrCode::size(175)->format('svg')->generate($url);

        return [
            'brand' => $this->brand->name,
            'brand_image' => $this->brand->image,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'terms' => $this->terms,
            'contact' => $this->contact,
            'name_maps' => $this->name_maps,
            'url_maps' => $this->url_maps,
            'country' => $this->country,
            'city' => $this->city,
            'date' => $this->date,
            'due_date' => $this->due_date,
            'time' => Carbon::parse($this->time)->format('H:i'),
            'due_time' => Carbon::parse($this->due_time)->format('H:i'),
            'url' => base64_encode($svgString),
            'image' => $images,
            'class' => $this->classes
                ->sortBy('order')
                ->values()
                ->map(function ($class) {
                    $sessions = $class->sessionPromotionView
                        ->where('is_active', true)
                        ->sortBy('order')
                        ->values()
                        ->map(function ($session) {
                            return [
                                'name session' => $session->name,
                                'description' => $session->description,
                                'time' => Carbon::parse($session->time)->format('H:i'),
                                'due_time' => Carbon::parse($session->due_time)->format('H:i'),
                                'price' => $session->price,
                                'promotion_type' => $session->promotion_type,
                                'promotion_value' => $session->promotion_value,
                                'promotion_after_promo' => $session->promotion_after_promo,
                            ];
                        });
                    return $sessions->isNotEmpty() ? [
                        'name class' => $class->name,
                        'sessions' => $sessions
                    ] : null;
                })
                ->filter() // Hapus class yang tidak punya sesi aktif
                ->values(),
        ];
    }
}
