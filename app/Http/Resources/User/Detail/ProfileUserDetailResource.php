<?php

namespace App\Http\Resources\User\Detail;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileUserDetailResource extends JsonResource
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
            'detail' => $this->whenLoaded('userDetail', function () {
                return [
                    "profession" => [
                        "id" => $this->userDetail->profession_id ? strval($this->userDetail->profession_id) : null,
                        "name" => $this->userDetail->profession ? $this->userDetail->profession->name : null,
                    ],
                    'topic_reference' => $this->whenLoaded('userDetail', function () {
                        return $this->userDetail->userHasReferences->map(function ($reference) {
                            return [
                                'id' => strval($reference->topicReference->id),
                                'name' => $reference->topicReference->name,
                            ];
                        });
                    }),
                    "first_name" => $this->userDetail->first_name,
                    "middle_name" => $this->userDetail->middle_name,
                    "last_name" => $this->userDetail->last_name,
                    "phone" => $this->userDetail->phone,
                    "gender" => $this->userDetail->gender,
                    "birth_date" => $this->userDetail->birth_date,
                    "country" => $this->userDetail->country,
                    "city" => $this->userDetail->city,
                    "image" => $this->userDetail->image,
                ];
            }),


        ];
    }
}
