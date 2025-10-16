<?php

namespace App\Http\Resources\Admin\Detail;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClientDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'profession' => $this->profession ? $this->profession->name : null,
            'first_name' => $this->first_name,
            'middle_name' => $this->middle_name,
            'last_name' => $this->last_name,
            'phone' => $this->phone,
            'gender' => $this->gender,
            'birth_date' => $this->birth_date,
            'country' => $this->country,
            'image' => $this->image,
            'topic_references' => $this->userHasReferences->map(function ($userHasReference) {
                return $userHasReference->topicReference ? $userHasReference->topicReference->name : null;
            }),
        ];
    }
}
