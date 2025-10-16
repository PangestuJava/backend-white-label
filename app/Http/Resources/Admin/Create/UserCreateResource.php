<?php

namespace App\Http\Resources\Admin\Create;

use Illuminate\Http\Request;
use App\Http\Resources\Admin\Index\RoleResource;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Admin\Detail\ClientDetailResource;

class UserCreateResource extends JsonResource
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
            'password' => $this->password_plain,
            'user_detail' => new ClientDetailResource($this->whenLoaded('userDetail')),
            'roles' => RoleResource::collection($this->whenLoaded('roles')),
        ];
    }
}
