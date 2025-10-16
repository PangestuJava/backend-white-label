<?php

namespace App\Http\Resources\User\Index;

use App\Http\Resources\User\Detail\UserRegistrationDetailResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserRegistrationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'username' => $this->username,
            'email' => $this->email,
            'is_admin' => $this->is_admin,
            'user_detail' => new UserRegistrationDetailResource($this->userDetail),
        ];
    }
}
