<?php

namespace App\Http\Resources\Company\Index;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WithdrawResource extends JsonResource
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
            'income' => floor($this->income),
            'withdraw' => floor($this->amount),
            'notes' => $this->status != 'failed' ? $this->notes : $this->description,
            'date_request' => $this->created_at,
            'status' => $this->status,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
        ];
    }
}
