<?php

namespace App\Http\Resources\User\Index;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventVoucherResource extends JsonResource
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
            'event_id' => $this->event_id,
            'name' => $this->name,
            'type' => $this->type,
            'code' => $this->code,
            'value' => $this->value,
            'quota' => $this->quota,
            'date' => $this->date,
            'due_date' => $this->due_date,
            'sessions' => $this->eventVoucherSessions->map(function ($eventVoucherSession) {
                return [
                    'value' => $eventVoucherSession->session_id,
                    'label' => $eventVoucherSession->session->name,
                ];
            })->toArray(),
        ];
    }
}
