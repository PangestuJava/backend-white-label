<?php

namespace App\Http\Resources\Company\Index;

use Carbon\Carbon;
use App\Models\UserEvent;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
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
            'name' => $this->name,
            'slug' => $this->slug,
            'total_participants' => 'N/A',
            'date' => Carbon::parse($this->date)->format('Y-m-d'),
            'due_date' => Carbon::parse($this->due_date)->format('Y-m-d'),
            'status' => $this->is_active,
        ];
    }
}
