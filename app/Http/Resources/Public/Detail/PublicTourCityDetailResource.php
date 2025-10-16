<?php

namespace App\Http\Resources\Public\Detail;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Public\Index\PublicTourCityResource;

class PublicTourCityDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // $totalTour = DB::table('tour_has_city_destinations')
        //     ->where('city_destination_id', $this->id) // Asumsi id city_destination disimpan di sini
        //     ->count();
        // $totalTour = DB::table('tour_has_city_destinations')
        //     ->where('city_destination_id', $this->cityDestinations->first()->id) // Pastikan menggunakan id yang benar
        //     ->count();
        $firstTicketTour = $this->ticketTour->first();
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'slug' => $this->slug,
            'price' => $firstTicketTour ? (float) $firstTicketTour->price_domestic : null,
            'image' => $this->mediaTours->first()->image ?? null,
            'type' => $this->tourTypes->isEmpty() ? null : $this->tourTypes->map(function ($type) {
                return [
                    'id' => $type->id,
                    'name' => $type->name,
                ];
            }),
        ];
    }
}