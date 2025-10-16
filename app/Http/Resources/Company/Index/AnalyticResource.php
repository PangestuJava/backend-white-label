<?php

namespace App\Http\Resources\Company\Index;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AnalyticResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'net_income' => $this->resource[0],
            'total_transactions' => $this->resource[1],
            'total_clicks' => $this->resource[2],
            'checkin_data' => [
                'labels' => $this->resource[3],
                'values' => $this->resource[4],
            ],
            'promo_data' => [
                'without_promo' => $this->resource[5],
                'values' => $this->resource[6],
            ],
            'payment_method' => [
                'labels' => $this->resource[7]->keys()->values(),
                'values' => $this->resource[7]->values()
            ],
            'ticket_data' => [
                'labels' => $this->resource[8]->keys()->values(),
                'values' => $this->resource[8]->values()
            ],
        ];
    }
}
