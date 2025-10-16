<?php

namespace App\Http\Requests\User\Store;

use App\Models\Tour;
use App\Models\TicketTour;
use App\Models\TicketTourHasQuota;
use App\Traits\Http\HasHttpResponse;
use Illuminate\Foundation\Http\FormRequest;

class StoreTourTicketRequest extends FormRequest
{
    use HasHttpResponse;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function getBasePath(): string
    {
        return url()->current();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $ticketTour = TicketTourHasQuota::where('ticket_tour_id', $this->input('ticket_tour_id'))
            ->where('date', $this->input('date'))
            ->first();
        $this->handleResourceNotExist($ticketTour, 'Mismatch between Ticket and Date. Please check the ticket_tour_id and date.');

        return [
            'ticket_tour_id' => 'required|integer|exists:ticket_tours,id',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
        ];
    }
}
