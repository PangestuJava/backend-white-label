<?php

namespace App\Http\Resources\Admin\Index;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RatingResource extends JsonResource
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
            "fullname" => $this->user->userDetail->first_name . " " . $this->user->userDetail->middle_name . " " . $this->user->userDetail->last_name,
            "rate" => $this->rate,
            "review" => $this->review,
            "title_review" => $this->title_review,
            "status" => $this->status,
            "created_at" => $this->created_at,
            "updated_at" => $this->updated_at,

        ];
    }
}