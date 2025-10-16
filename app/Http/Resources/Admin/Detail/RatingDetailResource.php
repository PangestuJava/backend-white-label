<?php

namespace App\Http\Resources\Admin\Detail;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RatingDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "uuid" => $this->uuid,
            "unit_name" => $this->unit->name,
            "user" => [
                "user_detail" => [
                    "first_name" => $this->user->userDetail->first_name,
                    "middle_name" => $this->user->userDetail->middle_name,
                    "last_name" => $this->user->userDetail->last_name,
                ]
            ],
            "rate" => $this->rate,
            "is_recommend" => $this->is_recommend,
            "is_private" => $this->is_private,
            "review" => $this->review,
            "title_review" => $this->title_review,
            "status" => $this->status,

        ];
    }
}