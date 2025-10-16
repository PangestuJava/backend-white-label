<?php

namespace App\Http\Resources\Admin\Detail;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileAdminDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'username' => $this->username,
            'email' => $this->email,
            'first_name' => $this->userDetail->first_name,
            'middle_name' => $this->userDetail->middle_name,
            'last_name' => $this->userDetail->last_name,
            'phone' => $this->userDetail->phone,
            'gender' => $this->userDetail->gender,
            'birth_date' => $this->userDetail->birth_date,
            'country' => $this->userDetail->country,
            'city' => $this->userDetail->city,
            'image' => $this->userDetail->image,
        ];
    }
}
