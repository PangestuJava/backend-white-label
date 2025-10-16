<?php

namespace App\Http\Resources\Admin\Index;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'username' => $this->username,
            'email' => $this->email,
            'name' => $this->userDetail->first_name .
                ($this->userDetail->middle_name ? ' ' . $this->userDetail->middle_name : '') .
                ($this->userDetail->last_name ? ' ' . $this->userDetail->last_name : ''),
            'country' => $this->userDetail->country,
            'image' => $this->userDetail->image,
        ];
    }
}
