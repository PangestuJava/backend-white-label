<?php

namespace App\Http\Resources\Admin\Detail;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailWithdrawResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid_withdraw' => $this->uuid,
            'name_request' => $this->user->userDetail->first_name .
                ($this->user->userDetail->middle_name ? ' ' . $this->user->userDetail->middle_name : '') .
                ($this->user->userDetail->last_name ? ' ' . $this->user->userDetail->last_name : ''),
            'income' => $this->income,
            'bank_name' => $this->bank_name,
            'bank_account_name' => $this->bank_account_name,
            'bank_account_number' => $this->bank_account_number,
            'amount' => $this->amount,
            'status' => $this->status,
            'notes' => $this->notes,
            'description' => $this->description,
            'created_at' => $this->created_at,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
        ];
    }
}
