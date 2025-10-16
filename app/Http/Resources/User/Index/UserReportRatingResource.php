<?php

namespace App\Http\Resources\User\Index;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserReportRatingResource extends JsonResource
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
            "fullname" => $this->user->userDetail->first_name . " " . $this->user->userDetail->middle_name . " " . $this->user->userDetail->last_name,
            "rating" => [
                "review" => $this->rating->review,
                "title_review" => $this->rating->title_review,
            ],
            "reason" => $this->reason,
            "created_at" => $this->created_at,
            "updated_at" => $this->updated_at,
        ];
    }
}
